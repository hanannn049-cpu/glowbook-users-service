
@props([
    'title',
    'description',
    'button',
    'url' => null
])

<div class="col-sm-6 col-xl-3">

    <div class="card h-100">

        <div class="card-body d-flex flex-column">

            <h4>{{ __($title) }}</h4>

            <p class="text-muted">
                {{ __($description) }}
            </p>

            <div class="mt-auto">

                @if($url)

                    <a href="{{ $url }}"
                       class="btn btn-primary">

                        {{ __($button) }}

                    </a>

                @else

                    <button type="button"
                            class="btn btn-secondary"
                            disabled>

                        {{ __('Service Unavailable') }}

                    </button>

                @endif

            </div>

        </div>

    </div>

</div>
