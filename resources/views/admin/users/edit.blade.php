@extends('layouts.app')

@section('title', __('Edit User') . ' | GlowBook')

@section('content')
<div class="container">

    <h2 class="mb-4">{{ __('Edit User') }}</h2>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.users.update', $user) }}">

                @method('PUT')

                @include('admin.users.form')

            </form>

        </div>
    </div>

</div>
@endsection