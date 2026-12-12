@csrf

@include('layouts.alerts')

<div class="mb-3">

    <label for="name">{{ __('Name') }}</label>

    <input id="name"
           type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $user->name ?? '') }}"
           required>

</div>

<div class="mb-3">

    <label for="email">{{ __('Email') }}</label>

    <input id="email"
           type="email"
           name="email"
           class="form-control"
           value="{{ old('email', $user->email ?? '') }}"
           required>

</div>

@unless(isset($user))

    <div class="mb-3">

        <label for="password">{{ __('Password') }}</label>

        <input id="password"
               type="password"
               name="password"
               class="form-control"
               minlength="8"
               required>

    </div>

@endunless

<div class="mb-3">

    <label for="role">{{ __('Role') }}</label>

    <select id="role"
            name="role"
            class="form-select"
            required>

        @foreach(['customer','beautician','admin'] as $role)

            <option value="{{ $role }}"
                @selected(old('role', $user->role ?? 'customer') == $role)>

                {{ __(ucfirst($role)) }}

            </option>

        @endforeach

    </select>

</div>

<div class="mb-3">

    <label for="is_active">{{ __('Status') }}</label>

    <select id="is_active"
            name="is_active"
            class="form-select">

        <option value="1"
            @selected(old('is_active', $user->is_active ?? 1) == 1)>

            {{ __('Active') }}

        </option>

        <option value="0"
            @selected(old('is_active', $user->is_active ?? 1) == 0)>

            {{ __('Inactive') }}

        </option>

    </select>

</div>

<button type="submit" class="btn btn-primary">
    {{ __('Save') }}
</button>

<a href="{{ route('admin.users.index') }}"
   class="btn btn-secondary">

    {{ __('Cancel') }}

</a>