
@props([
    'label',
    'value' => null,
    'source' => null
])

<div class="col-sm-6 col-lg-3">

    <div class="card h-100">

        <div class="card-body">

            <h6 class="text-muted">
                {{ __($label) }}
            </h6>

            <h2 class="mb-2">
                {{ $value ?? '—' }}
            </h2>

            @if(is_null($value))

                <span class="badge bg-secondary">
                    {{ __('Service Unavailable') }}
                </span>

            @endif

            @if($source)

                <div class="small text-muted mt-2">
                    {{ __($source) }}
                </div>

            @endif

        </div>

    </div>

</div>
