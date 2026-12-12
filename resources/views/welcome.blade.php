@extends('layouts.app')

@section('title', __('Beauty & Wellness') . ' | GlowBook')

@section('content')
<div class="container">

    <section class="hero-section my-4">

        <div class="row align-items-center g-5">

            <div class="col-md-7">

                <div class="hero-label mb-3">
                    {{ __('Beauty & Wellness') }}
                </div>

                <h1>
                    {{ __('Your Beauty.') }}<br>
                    {{ __('Your Time.') }}
                </h1>

                <p class="my-4">
                    {{ __('Discover professional beauty specialists and enjoy a seamless booking experience designed around you.') }}
                </p>

                @guest

                    <a href="{{ route('register') }}"
                       class="btn btn-primary mx-1">
                        {{ __('Get Started') }}
                    </a>

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-primary mx-1">
                        {{ __('Sign In') }}
                    </a>

                @else

                    <a href="{{ route('home') }}"
                       class="btn btn-primary">
                        {{ __('My Dashboard') }}
                    </a>

                @endguest

            </div>

            <div class="col-md-5">

                <div class="hero-visual">

                    <h2>GlowBook</h2>

                    <p>
                        {{ __('A little luxury.') }}<br>
                        {{ __('A moment for yourself.') }}
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="py-5">

        <div class="text-center mb-5">

            <div class="hero-label mb-2">
                {{ __('Our Services') }}
            </div>

            <h2 class="display-5">
                {{ __('Beauty, Made Simple') }}
            </h2>

            <p class="text-muted">
                {{ __('Explore services tailored to your needs.') }}
            </p>

        </div>

        <div class="row g-4">

            @foreach([
                ['01', 'Hair Styling', 'Discover your perfect hairstyle.'],
                ['02', 'Makeup', 'Look and feel your best.'],
                ['03', 'Nail Care', 'Elegant care for every occasion.'],
                ['04', 'Skin Care', 'Give your skin the attention it deserves.']
            ] as $service)

                <div class="col-lg-3 col-md-6">

                    <div class="card service-card h-100">

                        <div class="service-number mb-3">
                            {{ $service[0] }}
                        </div>

                        <h3>{{ __($service[1]) }}</h3>

                        <p class="text-muted mb-0">
                            {{ __($service[2]) }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    <section class="text-center py-5 mb-4">

        <h2 class="display-5">
            {{ __('Your Next Glow Starts Here') }}
        </h2>

        <p class="text-muted my-3">
            {{ __('Join GlowBook and discover a better beauty experience.') }}
        </p>

        @guest

            <a href="{{ route('register') }}"
               class="btn btn-primary">
                {{ __('Join GlowBook') }}
            </a>

        @else

            <a href="{{ route('home') }}"
               class="btn btn-primary">
                {{ __('Go to Dashboard') }}
            </a>

        @endguest

    </section>

</div>
@endsection