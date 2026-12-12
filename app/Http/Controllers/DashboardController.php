<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BeauticianProfile;
use App\Services\GlowBookClient;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class DashboardController extends Controller
{
    public function __construct(
        private GlowBookClient $client
    ) {}

    public function admin(Request $request)
    {
        return $this->withToken($request, function ($token) {

            $today = now('Asia/Riyadh')->toDateString();

            $bookings = $this->bookings($token);

            $revenue = $this->client->get(
                'payments',
                '/api/payments/revenue',
                $token,
                ['date' => $today]
            );

            $reviews = $this->client->get(
                'reviews',
                '/api/reviews',
                $token
            );

            return view('admin.dashboard', [

                // Users Service
                'totalUsers' => User::count(),

                'customers' => User::where(
                    'role', 'customer'
                )->count(),

                'beauticians' => User::where(
                    'role', 'beautician'
                )->count(),

                'admins' => User::where(
                    'role', 'admin'
                )->count(),

                'activeUsers' => User::where(
                    'is_active', true
                )->count(),

                'inactiveUsers' => User::where(
                    'is_active', false
                )->count(),

                'totalProfiles' => BeauticianProfile::count(),

                'recentUsers' => User::latest()
                    ->take(5)
                    ->get(),

                // Bookings Service
                'totalBookings' => $bookings?->count(),

                'todayAppointments' =>
                    $this->todayAppointments($bookings)?->count(),

                'pendingBookings' => $bookings
                    ?->where('status', 'pending')
                    ->count(),

                // Payments Service
                'todayRevenue' => $revenue['total_revenue']
                    ?? null,

                'paidBookings' => $revenue['paid_count']
                    ?? null,

                // Reviews Service
                'averageRating' => $reviews['average']
                    ?? null,

                'totalReviews' => $reviews['count']
                    ?? null,

                'links' => config(
                    'glowbook.links.admin', []
                ),

            ]);
        });
    }

    public function customer(Request $request)
    {
        return $this->withToken($request, function ($token)
            use ($request) {

            $user = $request->user();

            $bookings = $this->bookings($token)
                ?->filter(
                    fn ($booking) =>
                        (int) $booking['customer_id']
                        === (int) $user->id
                )->values();

            $upcoming = $this->upcomingAppointments(
                $bookings
            );

            $payments = $this->client->all(
                'payments',
                '/api/payments',
                $token,
                ['status' => 'pending']
            );

            $reviews = $this->client->all(
                'reviews',
                '/api/reviews',
                $token,
                [],
                'reviews'
            );

            return view('customer.dashboard', [

                'upcomingBookings' => $upcoming?->count(),

                'completedBookings' => $bookings
                    ?->where('status', 'completed')
                    ->count(),

                'pendingPayments' => $payments === null
                    ? null
                    : collect($payments)
                        ->filter(
                            fn ($payment) =>
                                (int) ($payment['customer_id'] ?? 0)
                                === (int) $user->id
                                && ($payment['status'] ?? '') === 'pending'
                        )->count(),

                'reviewsCount' => $reviews === null
                    ? null
                    : collect($reviews)
                        ->where('customer_id', $user->id)
                        ->count(),

                'appointments' => $upcoming?->take(10),

                'links' => config(
                    'glowbook.links.customer', []
                ),

            ]);
        });
    }

    public function beautician(Request $request)
    {
        return $this->withToken($request, function ($token)
            use ($request) {

            $profile = $request->user()
                ->beauticianProfile;

            $profileId = $profile?->id;

            $bookings = $profileId
                ? $this->bookings($token)
                    ?->filter(
                        fn ($booking) =>
                            (int) $booking['beautician_id']
                            === (int) $profileId
                    )->values()
                : collect();

            $today = $this->todayAppointments($bookings);

            $upcoming = $this->upcomingAppointments(
                $bookings
            );

            // Reviews belonging to this beautician's bookings.
            $averageRating = null;

            if ($bookings !== null && $bookings->isNotEmpty()) {

                $reviews = $this->client->all(
                    'reviews',
                    '/api/reviews',
                    $token,
                    [],
                    'reviews'
                );

                if ($reviews !== null) {

                    $bookingIds = $bookings
                        ->pluck('id')
                        ->map(fn ($id) => (int) $id)
                        ->all();

                    $ownReviews = collect($reviews)
                        ->filter(
                            fn ($review) =>
                                in_array(
                                    (int) ($review['booking_id'] ?? 0),
                                    $bookingIds,
                                    true
                                )
                        );

                    if ($ownReviews->isNotEmpty()) {

                        $averageRating = number_format(
                            $ownReviews->avg('rating'),
                            1
                        ) . ' / 5';
                    }
                }
            }

            return view('beautician.dashboard', [

                'todayAppointments' => $today?->count(),

                'upcomingAppointments' => $upcoming?->count(),

                'completedAppointments' => $bookings
                    ?->where('status', 'completed')
                    ->count(),

                'averageRating' => $averageRating,

                'schedule' => $today,

                'links' => config(
                    'glowbook.links.beautician', []
                ),

            ]);
        });
    }

    private function bookings(string $token): ?Collection
    {
        // Enable only after confirming that Bookings uses
        // the actual user IDs and enforces access control.
        if (!config('glowbook.bookings_verified')) {
            return null;
        }

        $records = $this->client->all(
            'bookings',
            '/api/bookings',
            $token
        );

        if ($records === null) {
            return null;
        }

        foreach ($records as $record) {

            if (
                !isset(
                    $record['id'],
                    $record['customer_id'],
                    $record['beautician_id'],
                    $record['start_time'],
                    $record['end_time'],
                    $record['price'],
                    $record['status']
                )
                || !is_numeric($record['price'])
                || !$this->parseDate($record['start_time'])
                || !$this->parseDate($record['end_time'])
            ) {
                return null;
            }
        }

        return collect($records)->unique('id')->values();
    }

    private function todayAppointments(
        ?Collection $bookings
    ): ?Collection {

        return $bookings?->filter(function ($booking) {

            $start = $this->parseDate(
                $booking['start_time'] ?? null
            );

            return $start
                && $start->isToday()
                && $booking['status'] !== 'cancelled';

        })->sortBy('start_time')->values();
    }

    private function upcomingAppointments(
        ?Collection $bookings
    ): ?Collection {

        return $bookings?->filter(function ($booking) {

            $start = $this->parseDate(
                $booking['start_time'] ?? null
            );

            return $start
                && $start->isFuture()
                && in_array(
                    $booking['status'],
                    ['pending', 'confirmed'],
                    true
                );

        })->sortBy('start_time')->values();
    }

    private function parseDate($value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value)
                ->timezone('Asia/Riyadh');

        } catch (Throwable $e) {
            return null;
        }
    }

    private function withToken(
        Request $request,
        callable $callback
    ) {
        $user = $request->user();

        abort_unless(
            $user && $user->is_active,
            403
        );

        $accessToken = $user->createToken(
            'dashboard-integration',
            ['*'],
            now()->addMinutes(5)
        );

        try {
            return $callback(
                $accessToken->plainTextToken
            );

        } finally {
            $accessToken->accessToken->delete();
        }
    }
}
