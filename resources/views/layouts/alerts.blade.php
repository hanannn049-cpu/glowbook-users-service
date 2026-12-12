@foreach(['success', 'error'] as $type)

    @if(session($type))

        <div class="alert alert-{{ $type === 'error' ? 'danger' : 'success' }}"
             role="alert">

            {{ __(session($type)) }}

        </div>

    @endif

@endforeach

@if($errors->any())

    <div class="alert alert-danger" role="alert">

        @foreach($errors->all() as $error)

            <div>{{ __($error) }}</div>

        @endforeach

    </div>

@endif