@extends('layouts.app')

@section('title', __('Login') . ' | GlowBook')

@section('content')
<div class="container">

    <div class="auth-wrapper">

        <div class="card auth-card">

            <div class="row g-0">

                <div class="col-md-5 auth-visual">

                    <h2>GlowBook</h2>

                    <p>
                        {{ __('Welcome back to your world of beauty. Your next glow is waiting.') }}
                    </p>

                </div>

                <div class="col-md-7 auth-form">

                    <h1>{{ __('Welcome Back') }}</h1>

                    <p class="text-muted mb-4">
                        {{ __('Sign in to your account.') }}
                    </p>

                    <form method="POST"
                          action="{{ route('login') }}">

                        @csrf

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
                                   autocomplete="email"
                                   autofocus>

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
                                   autocomplete="current-password">

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ __($message) }}
                                </div>
                            @enderror

                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">

                            <div class="form-check">

                                <input type="checkbox"
                                       class="form-check-input"
                                       name="remember"
                                       id="remember"
                                       {{ old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label"
                                       for="remember">

                                    {{ __('Remember Me') }}

                                </label>

                            </div>

                            @if(Route::has('password.request'))

                                <a href="{{ route('password.request') }}">
                                    {{ __('Forgot Password?') }}
                                </a>

                            @endif

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            {{ __('Sign In') }}

                        </button>

                        <p class="text-center mt-4 mb-0">

                            {{ __("Don't have an account?") }}

                            <a href="{{ route('register') }}">
                                {{ __('Create Account') }}
                            </a>

                        </p>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection