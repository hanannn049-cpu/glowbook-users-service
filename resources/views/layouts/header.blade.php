<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            GlowBook
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="{{ __('Toggle navigation') }}">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        {{ __('Home') }}
                    </a>
                </li>

                @auth

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>

                    @if(auth()->user()->role === 'admin')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="{{ route('admin.users.index') }}">
                                {{ __('Users') }}
                            </a>
                        </li>

                    @elseif(auth()->user()->role === 'beautician')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="{{ route('beautician.profile') }}">
                                {{ __('My Profile') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link"
                               href="{{ route('beautician.hours') }}">
                                {{ __('Working Hours') }}
                            </a>
                        </li>

                    @endif

                @endauth

            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">

                        {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}

                    </a>

                </li>

                @guest

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            {{ __('Login') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary"
                           href="{{ route('register') }}">
                            {{ __('Create Account') }}
                        </a>
                    </li>

                @else

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            {{ auth()->user()->name }}

                        </a>

                        <ul class="dropdown-menu {{ app()->getLocale() === 'ar' ? 'dropdown-menu-start text-end' : 'dropdown-menu-end' }}">

                            <li>
                                <span class="dropdown-item-text text-muted">
                                    {{ __(ucfirst(auth()->user()->role)) }}
                                </span>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>

                                <form method="POST"
                                      action="{{ route('logout') }}">

                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item">
                                        {{ __('Logout') }}
                                    </button>

                                </form>

                            </li>

                        </ul>

                    </li>

                @endguest

            </ul>

        </div>

    </div>
</nav>