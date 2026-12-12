@extends('layouts.app')

@section('title', __('Register') . ' | GlowBook')

@section('content')
<div class="container">

    <div class="auth-wrapper">

        <div class="card auth-card">

            <div class="row g-0">

                <div class="col-md-5 auth-visual">

                    <h2>GlowBook</h2>

                    <p>
                        {{ __('A beautiful experience begins here. Create your account and discover beauty on your own terms.') }}
                    </p>

                </div>

                <div class="col-md-7 auth-form">

                    <h1>{{ __('Create Account') }}</h1>

                    <p class="text-muted mb-4">
                        {{ __('Join the GlowBook community.') }}
                    </p>

                    <form method="POST"
                          action="{{ route('register') }}">

                        @csrf

                        <div class="mb-3">

                            <label for="name">
                                {{ __('Full Name') }}
                            </label>

                            <input id="name"
                                   type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   required
                                   autocomplete="name"
                                   autofocus>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ __($message) }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label for="email">
                                {{ __('Email Address') }}
                            </label>

                            <input id="email"
                                   type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email">

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ __($message) }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label for="password">
                                {{ __('Password') }}
                            </label>

                            <input id="password"
                                   type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required
                                   autocomplete="new-password">

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ __($message) }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-4">

                            <label for="password-confirmation">
                                {{ __('Confirm Password') }}
                            </label>

                            <input id="password-confirmation"
                                   type="password"
                                   name="password_confirmation"
                                   class="form-control @error('password_confirmation') is-invalid @enderror"
                                   required
                                   autocomplete="new-password">

                            @error('password_confirmation')
                                <div class="invalid-feedback">
                                    {{ __($message) }}
                                </div>
                            @enderror

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            {{ __('Create Account') }}

                        </button>

                        <p class="text-center mt-4 mb-0">

                            {{ __('Already have an account?') }}

                            <a href="{{ route('login') }}">
                                {{ __('Sign In') }}
                            </a>

                        </p>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection