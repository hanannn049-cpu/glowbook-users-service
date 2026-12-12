@extends('layouts.app')

@section('title', __('Customer Dashboard') . ' | GlowBook')

@section('content')
<div class="container">

    <h1>{{ __('Customer Dashboard') }}</h1>

    <p>
        {{ __('Welcome') }},
        {{ auth()->user()->name }}
    </p>

</div>
@endsection