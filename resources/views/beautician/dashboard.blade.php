
@extends('layouts.app')

@section('title', __('Beautician Dashboard') . ' | GlowBook')

@section('content')

<div class="container">

    {{-- Dashboard Header --}}

    <div class="mb-4">

        <h1>{{ __('Beautician Dashboard') }}</h1>

        <p class="text-muted">
            {{ __('Welcome') }},
            {{ auth()->user()->name }}
        </p>

    </div>

    {{-- Statistics --}}

    <div class="row g-3 mb-4">

        <x-dashboard-stat
            label="Today's Appointments"
            :value="$todayAppointments ?? null"
        />

        <x-dashboard-stat
            label="Upcoming Appointments"
            :value="$upcomingAppointments ?? null"
        />

        <x-dashboard-stat
            label="Completed Appointments"
            :value="$completedAppointments ?? null"
        />

        <x-dashboard-stat
            label="Average Rating"
            :value="$averageRating ?? null"
        />

    </div>

    {{-- My Workspace --}}

    <h3 class="mb-3">
        {{ __('My Workspace') }}
    </h3>

    <div class="row g-3 mb-4">

        <x-dashboard-action
            title="My Profile"
            description="Manage your professional information."
            button="Manage Profile"
            :url="route('beautician.profile')"
        />

        <x-dashboard-action
            title="Working Hours"
            description="Manage your weekly availability."
            button="Manage Hours"
            :url="route('beautician.hours')"
        />

        <x-dashboard-action
            title="My Appointments"
            description="View your assigned customer appointments."
            button="View Appointments"
            url="#appointments"
        />

        <x-dashboard-action
            title="My Reviews"
            description="View customer feedback about your services."
            button="View Reviews"
            :url="$links['reviews'] ?? null"
        />

    </div>

    {{-- Appointments --}}

    <div class="card mb-4" id="appointments">

        <div class="card-body">

            <h4 class="mb-3">
                {{ __("Today's Schedule") }}
            </h4>

            @if(isset($schedule))

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>
                                <th>{{ __('Booking ID') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Service') }}</th>
                                <th>{{ __('Start Time') }}</th>
                                <th>{{ __('End Time') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($schedule as $appointment)

                                <tr>

                                    <td>
                                        {{ $appointment['id'] ?? '—' }}
                                    </td>

                                    <td>
                                        {{ data_get(
                                            $appointment,
                                            'customer.name',
                                            $appointment['customer_id'] ?? '—'
                                        ) }}
                                    </td>

                                    <td>
                                        {{ data_get(
                                            $appointment,
                                            'service.name',
                                            '—'
                                        ) }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse(
                                            $appointment['start_time']
                                        )->timezone('Asia/Riyadh')
                                        ->format('H:i') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse(
                                            $appointment['end_time']
                                        )->timezone('Asia/Riyadh')
                                        ->format('H:i') }}
                                    </td>

                                    <td>

                                        @php
                                            $status = $appointment['status'] ?? '';

                                            $badge = match($status) {
                                                'confirmed' => 'success',
                                                'completed' => 'primary',
                                                'pending' => 'warning',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp

                                        <span class="badge bg-{{ $badge }}">
                                            {{ __(ucfirst($status)) }}
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6"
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
