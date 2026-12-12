<footer class="footer mt-auto">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="footer-brand">GlowBook</div>

                <p class="mt-2">
                    {{ __('Your beauty, your time, your GlowBook.') }}
                </p>

            </div>

            <div class="col-md-6 {{ app()->getLocale() === 'ar' ? 'text-md-start' : 'text-md-end' }}">

                <p class="mb-0">
                    &copy; {{ date('Y') }} GlowBook.
                    {{ __('All rights reserved.') }}
                </p>

            </div>

        </div>

    </div>

</footer>