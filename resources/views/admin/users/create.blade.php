@extends('layouts.app')

@section('title', __('Add User') . ' | GlowBook')

@section('content')
<div class="container">

    <h2 class="mb-4">{{ __('Add User') }}</h2>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.users.store') }}">

                @include('admin.users.form')

            </form>

        </div>
    </div>

</div>
@endsection