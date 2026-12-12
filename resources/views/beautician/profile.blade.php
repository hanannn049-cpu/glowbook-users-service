@extends('layouts.app')

@section('title', __('My Profile') . ' | GlowBook')

@section('content')
<div class="container">

    <h2 class="mb-4">{{ __('My Profile') }}</h2>

    @include('layouts.alerts')

    <div class="card">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('beautician.profile.update') }}">

                @csrf

                <div class="mb-3">

                    <label for="name">{{ __('Name') }}</label>

                    <input id="name"
                           class="form-control"
                           value="{{ auth()->user()->name }}"
                           readonly>

                </div>

                <div class="mb-3">

                    <label for="specialization">
                        {{ __('Specialization') }}
                    </label>

                    <input id="specialization"
                           type="text"
                           name="specialization"
                           class="form-control"
                           value="{{ old('specialization', $profile->specialization ?? '') }}"
                           required>

                </div>

                <div class="mb-3">

                    <label for="bio">
                        {{ __('Biography') }}
                    </label>

                    <textarea id="bio"
                              name="bio"
                              class="form-control"
                              rows="4">{{ old('bio', $profile->bio ?? '') }}</textarea>

                </div>

                <div class="mb-3">

                    <label for="experience_years">
                        {{ __('Years of Experience') }}
                    </label>

                    <input id="experience_years"
                           type="number"
                           name="experience_years"
                           class="form-control"
                           min="0"
                           max="60"
                           value="{{ old('experience_years', $profile->experience_years ?? 0) }}"
                           required>

                </div>

                <button type="submit" class="btn btn-primary">

                    {{ __('Save Profile') }}

                </button>

                <a href="{{ route('beautician.dashboard') }}"
                   class="btn btn-secondary">

                    {{ __('Back') }}

                </a>

            </form>

        </div>

    </div>

</div>
@endsection