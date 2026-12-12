
@extends('layouts.app')

@section('title', __('Admin Dashboard') . ' | GlowBook')

@section('content')

<div class="container">

    {{-- Dashboard Header --}}

    <div class="mb-4">

        <h1 class="mb-2">
            {{ __('Admin Dashboard') }}
        </h1>

        <p class="text-muted">
            {{ __('Welcome') }},
            {{ auth()->user()->name }}
        </p>

    </div>

    {{-- User Statistics --}}

    <h3 class="mb-3">
        {{ __('Users Overview') }}
    </h3>

    <div class="row g-3 mb-4">

        <x-dashboard-stat
            label="Total Users"
            :value="$totalUsers"
        />

        <x-dashboard-stat
            label="Customers"
            :value="$customers"
        />

        <x-dashboard-stat
            label="Beauticians"
            :value="$beauticians"
        />

        <x-dashboard-stat
            label="Active Users"
            :value="$activeUsers"
        />

    </div>

    {{-- Salon Statistics --}}

    <h3 class="mb-3">
        {{ __('Salon Overview') }}
    </h3>

    <div class="row g-3 mb-4">

        <x-dashboard-stat
            label="Total Bookings"
            :value="$totalBookings ?? null"
            source="Bookings Service"
        />

        <x-dashboard-stat
            label="Today's Appointments"
            :value="$todayAppointments ?? null"
            source="Bookings Service"
        />

        <x-dashboard-stat
            label="Pending Bookings"
            :value="$pendingBookings ?? null"
            source="Bookings Service"
        />

        <x-dashboard-stat
            label="Today's Revenue"
            :value="isset($todayRevenue)
                ? number_format($todayRevenue, 2) . ' SAR'
                : null"
            source="Payments Service"
        />

        <x-dashboard-stat
            label="Paid Bookings"
            :value="$paidBookings ?? null"
            source="Payments Service"
        />

        <x-dashboard-stat
            label="Average Rating"
            :value="isset($averageRating)
                ? number_format($averageRating, 1) . ' / 5'
                : null"
            source="Reviews Service"
        />

        <x-dashboard-stat
            label="Total Reviews"
            :value="$totalReviews ?? null"
            source="Reviews Service"
        />

    </div>

    {{-- Salon Management --}}

    <h3 class="mb-3">
        {{ __('Salon Management') }}
    </h3>

    <div class="row g-3 mb-4">

        <x-dashboard-action
            title="Users Management"
            description="Manage customer, beautician and admin accounts."
            button="Manage All Users"
            :url="route('admin.users.index')"
        />

        <x-dashboard-action
            title="Bookings Management"
            description="Manage salon services and customer appointments."
            button="Manage Bookings"
            :url="$links['bookings'] ?? null"
        />

        <x-dashboard-action
            title="Payments Management"
            description="Monitor payments, revenue and refunds."
            button="Manage Payments"
            :url="$links['payments'] ?? null"
        />

        <x-dashboard-action
            title="Reviews Management"
            description="Monitor and manage customer feedback."
            button="Manage Reviews"
            :url="$links['reviews'] ?? null"
        />

    </div>

    {{-- User Analytics --}}

    <h3 class="mb-3">
        {{ __('User Analytics') }}
    </h3>

    <div class="row g-3 mb-4">

        {{-- User Roles Chart --}}

        <div class="col-md-6">

            <div class="card h-100">

                <div class="card-body">

                    <h5>{{ __('User Roles') }}</h5>

                    <div style="height: 280px;">

                        <canvas id="rolesChart"
                                role="img"
                                aria-label="{{ __('User Roles') }}">
                        </canvas>

                    </div>

                </div>

            </div>

        </div>

        {{-- Account Status Chart --}}

        <div class="col-md-6">

            <div class="card h-100">

                <div class="card-body">

                    <h5>{{ __('Account Status') }}</h5>

                    <div style="height: 280px;">

                        <canvas id="statusChart"
                                role="img"
                                aria-label="{{ __('Account Status') }}">
                        </canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Recent Users --}}

    <div class="card mb-4">

        <div class="card-body">

            <h5 class="mb-3">
                {{ __('Recent Users') }}
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Role') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentUsers as $user)

                            <tr>

                                <td>
                                    {{ $user->id }}
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td dir="ltr">
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ __(ucfirst($user->role)) }}
                                </td>

                                <td>

                                    @if($user->is_active)

                                        <span class="badge bg-success">
                                            {{ __('Active') }}
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            {{ __('Inactive') }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center text-muted">

                                    {{ __('No users found.') }}

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-primary">

                {{ __('Manage All Users') }}

            </a>

        </div>

    </div>

</div>

{{-- Chart.js --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        return;
    }

    const isArabic = @json(app()->getLocale() === 'ar');

    const chartLocale = isArabic
        ? 'ar-SA'
        : 'en-US';

    Chart.defaults.font.family = isArabic
        ? 'IBM Plex Sans Arabic, sans-serif'
        : 'Inter, sans-serif';

    // User Roles Chart

    new Chart(document.getElementById('rolesChart'), {

        type: 'bar',

        data: {

            labels: [
                @json(__('Customers')),
                @json(__('Beauticians')),
                @json(__('Admins'))
            ],

            datasets: [{

                label: @json(__('Users')),

                data: [
                    @json($customers),
                    @json($beauticians),
                    @json($admins)
                ],

                backgroundColor: [
                    '#631F1B',
                    '#626B48',
                    '#C5B8AE'
                ],

                borderRadius: 5

            }]

        },

        options: {

            locale: chartLocale,

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    rtl: isArabic
                },

                tooltip: {
                    rtl: isArabic
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    }

                }

            }

        }

    });

    // Account Status Chart

    new Chart(document.getElementById('statusChart'), {

        type: 'doughnut',

        data: {

            labels: [
                @json(__('Active')),
                @json(__('Inactive'))
            ],

            datasets: [{

                data: [
                    @json($activeUsers),
                    @json($inactiveUsers)
                ],

                backgroundColor: [
                    '#626B48',
                    '#631F1B'
                ]

            }]

        },

        options: {

            locale: chartLocale,

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    rtl: isArabic
                },

                tooltip: {
                    rtl: isArabic
                }

            }

        }

    });

});

</script>

@endsection
