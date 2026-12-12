@extends('layouts.app')

@section('title', __('Admin Dashboard') . ' | GlowBook')

@section('content')
<div class="container">

    <h1 class="mb-2">{{ __('Admin Dashboard') }}</h1>

    <p class="text-muted">
        {{ __('Welcome') }},
        {{ auth()->user()->name }}
    </p>

    <div class="row g-3 my-4">

        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">

                    <h6>{{ __('Total Users') }}</h6>
                    <h2>{{ $totalUsers }}</h2>

                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">

                    <h6>{{ __('Customers') }}</h6>
                    <h2>{{ $customers }}</h2>

                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">

                    <h6>{{ __('Beauticians') }}</h6>
                    <h2>{{ $beauticians }}</h2>

                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">

                    <h6>{{ __('Active Users') }}</h6>
                    <h2>{{ $activeUsers }}</h2>

                </div>
            </div>
        </div>

    </div>

    <div class="row g-3 mb-4">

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

    <div class="card mb-4">
        <div class="card-body">

            <h5>{{ __('Recent Users') }}</h5>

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

                        @foreach($recentUsers as $user)

                            <tr>

                                <td>{{ $user->id }}</td>

                                <td>{{ $user->name }}</td>

                                <td dir="ltr">{{ $user->email }}</td>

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

                        @endforeach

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

<script>

document.addEventListener('DOMContentLoaded', function () {

    const isArabic = @json(app()->getLocale() === 'ar');

    const chartLocale = isArabic ? 'ar-SA' : 'en-US';

    Chart.defaults.font.family = isArabic
        ? 'IBM Plex Sans Arabic, sans-serif'
        : 'Inter, sans-serif';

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
                ]
            }]

        },

        options: {

            locale: chartLocale,
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: { rtl: isArabic },
                tooltip: { rtl: isArabic }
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
                legend: { rtl: isArabic },
                tooltip: { rtl: isArabic }
            }

        }

    });

});

</script>

@endsection