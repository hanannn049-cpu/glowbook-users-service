@extends('layouts.app')

@section('title', __('Working Hours') . ' | GlowBook')

@section('content')
<div class="container">

    <h2 class="mb-4">{{ __('Working Hours') }}</h2>

    @include('layouts.alerts')

    <div class="card mb-4">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('beautician.hours.store') }}"
                  class="row g-3">

                @csrf

                <div class="col-md-4">

                    <label for="day">{{ __('Day') }}</label>

                    <select id="day"
                            name="day"
                            class="form-select">

                        @foreach([
                            'Sunday', 'Monday', 'Tuesday',
                            'Wednesday', 'Thursday',
                            'Friday', 'Saturday'
                        ] as $day)

                            <option value="{{ $day }}"
                                @selected(old('day') == $day)>

                                {{ __($day) }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="start_time">
                        {{ __('Start Time') }}
                    </label>

                    <input id="start_time"
                           type="time"
                           name="start_time"
                           class="form-control"
                           value="{{ old('start_time') }}"
                           required>

                </div>

                <div class="col-md-4">

                    <label for="end_time">
                        {{ __('End Time') }}
                    </label>

                    <input id="end_time"
                           type="time"
                           name="end_time"
                           class="form-control"
                           value="{{ old('end_time') }}"
                           required>

                </div>

                <div class="col-12">

                    <button type="submit"
                            class="btn btn-primary">

                        {{ __('Save Working Hours') }}

                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-bordered">

            <thead class="table-light">

                <tr>
                    <th>{{ __('Day') }}</th>
                    <th>{{ __('Start Time') }}</th>
                    <th>{{ __('End Time') }}</th>
                    <th>{{ __('Action') }}</th>
                </tr>

            </thead>

            <tbody>

                @forelse($hours as $hour)

                    <tr>

                        <td>{{ __($hour->day) }}</td>

                        <td>{{ substr($hour->start_time, 0, 5) }}</td>

                        <td>{{ substr($hour->end_time, 0, 5) }}</td>

                        <td>

                            <form method="POST"
                                  action="{{ route('beautician.hours.destroy', $hour->id) }}"
                                  data-confirm="{{ __('Delete working hours?') }}"
                                  onsubmit="return confirm(this.dataset.confirm)">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">

                                    {{ __('Delete') }}

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">

                            {{ __('No working hours added.') }}

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <a href="{{ route('beautician.dashboard') }}"
       class="btn btn-secondary">

        {{ __('Back to Dashboard') }}

    </a>

</div>
@endsection