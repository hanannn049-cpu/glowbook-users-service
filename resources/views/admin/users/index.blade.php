@extends('layouts.app')

@section('title', __('Users Management') . ' | GlowBook')

@section('content')
<div class="container">

    <h2 class="mb-4">{{ __('Users Management') }}</h2>

    @include('layouts.alerts')

    <div class="mb-3 d-flex gap-2 flex-wrap">

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary">

            {{ __('Dashboard') }}

        </a>

        <a href="{{ route('admin.users.create') }}"
           class="btn btn-primary">

            {{ __('Add User') }}

        </a>

    </div>

    <form method="GET"
          action="{{ route('admin.users.index') }}"
          class="row mb-4 g-2">

        <div class="col-md-5">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="{{ __('Search by ID, name or email') }}"
                   aria-label="{{ __('Search by ID, name or email') }}"
                   value="{{ request('search') }}">

        </div>

        <div class="col-md-3">

            <select name="role"
                    class="form-select"
                    aria-label="{{ __('Role') }}">

                <option value="">
                    {{ __('All Roles') }}
                </option>

                @foreach(['customer','beautician','admin'] as $role)

                    <option value="{{ $role }}"
                        @selected(request('role') == $role)>

                        {{ __(ucfirst($role)) }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-4">

            <button type="submit" class="btn btn-primary">
                {{ __('Search') }}
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-secondary">

                {{ __('Reset') }}

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="table-light">

                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Role') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>

            </thead>

            <tbody>

                @forelse($users as $user)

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

                        <td>

                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-warning btn-sm">

                                {{ __('Edit') }}

                            </a>

                            @if($user->id != auth()->id())

                                <form method="POST"
                                      action="{{ route('admin.users.destroy', $user) }}"
                                      class="d-inline"
                                      data-confirm="{{ __('Delete this user?') }}"
                                      onsubmit="return confirm(this.dataset.confirm)">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">

                                        {{ __('Delete') }}

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            {{ __('No users found.') }}
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $users->links('pagination::bootstrap-5') }}

</div>
@endsection