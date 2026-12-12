@extends('layouts.app')

@section('title', __('Beautician Dashboard') . ' | GlowBook')

@section('content')
<div class="container">

    <h1>{{ __('Beautician Dashboard') }}</h1>

    <p>
        {{ __('Welcome') }},
        {{ auth()->user()->name }}
    </p>

    <div class="row mt-4 g-3">

        <div class="col-md-6">

            <div class="card h-100">

                <div class="card-body">

                    <h4>{{ __('My Profile') }}</h4>

                    <p>
                        {{ __('Manage your professional information.') }}
                    </p>

                    <a href="{{ route('beautician.profile') }}"
                       class="btn btn-primary">

                        {{ __('Manage Profile') }}

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card h-100">

                <div class="card-body">

                    <h4>{{ __('Working Hours') }}</h4>

                    <p>
                        {{ __('Manage your weekly availability.') }}
                    </p>

                    <a href="{{ route('beautician.hours') }}"
                       class="btn btn-primary">

                        {{ __('Manage Hours') }}

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection