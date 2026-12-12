
@extends('layouts.app')

@section('title', __('Customer Dashboard') . ' | GlowBook')

@section('content')

<div class="container">

    <div class="mb-4">

        <h1>{{ __('Customer Dashboard') }}</h1>

        <p class="text-muted">
            {{ __('Welcome') }},
            {{ auth()->user()->name }}
        </p>

    </div>

    {{-- Booking Banner --}}

    <div class="card mb-4 text-white"
         style="background-color: #631F1B;">

        <div class="card-body p-4">

            <h2 class="text-white">
    {{ __('Your Next Beauty Experience') }}
</h2>

            <p>
                {{ __('Discover our beauty services and book your next appointment.') }}
            </p>

            @if(!empty($links['book']))

                <a href="{{ $links['book'] }}"
                   class="btn btn-light">

                    {{ __('Book an Appointment') }}

                </a>

            @else

                <button class="btn btn-light" disabled>

                    {{ __('Book an Appointment') }}

                </button>

            @endif

        </div>

    </div>

    {{-- Customer Statistics --}}

    <div class="row g-3 mb-4">

        <x-dashboard-stat
            label="Upcoming Bookings"
            :value="$upcomingBookings ?? null"
        />

        <x-dashboard-stat
            label="Completed Bookings"
            :value="$completedBookings ?? null"
        />

        <x-dashboard-stat
            label="Pending Payments"
            :value="$pendingPayments ?? null"
        />

        <x-dashboard-stat
            label="My Reviews"
            :value="$reviewsCount ?? null"
        />

    </div>

    {{-- Customer Services --}}

    <h3 class="mb-3">
        {{ __('My Services') }}
    </h3>

    <div class="row g-3 mb-4">

        <x-dashboard-action
            title="Browse Services"
            description="Explore available beauty services and prices."
            button="Browse Services"
            :url="$links['services'] ?? null"
        />

        <x-dashboard-action
            title="My Bookings"
            description="View and manage your appointments."
            button="View Bookings"
            :url="$links['bookings'] ?? null"
        />

        <x-dashboard-action
            title="My Payments"
            description="View your payments and payment history."
            button="View Payments"
            :url="$links['payments'] ?? null"
        />

        <x-dashboard-action
            title="My Reviews"
            description="View and manage your service reviews."
            button="View Reviews"
            :url="$links['reviews'] ?? null"
        />

    </div>

    {{-- Upcoming Appointments --}}

    <div class="card mb-4">

        <div class="card-body">

            <h4>{{ __('Upcoming Appointments') }}</h4>

            @if(isset($appointments))

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>{{ __('Service') }}</th>
                                <th>{{ __('Date and Time') }}</th>
                                <th>{{ __('Price') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($appointments as $appointment)

                                <tr>

                                    <td>
                                        {{ data_get($appointment, 'service.name', '—') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($appointment['start_time'])
                                            ->timezone('Asia/Riyadh')
                                            ->format('Y-m-d H:i') }}
                                    </td>

                                    <td>
                                        {{ number_format($appointment['price'], 2) }}
                                        SAR
                                    </td>

                                    <td>
                                        {{ __(ucfirst($appointment['status'])) }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4"
                                        class="text-center text-muted">

                                        {{ __('No appointments found.') }}

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            @else

                <p class="text-muted mb-0">

                    {{ __('Appointment data is currently unavailable.') }}

                </p>

            @endif

        </div>

    </div>

</div>

@endsection
