<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Dashboard')) | {{ config('app.name') }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/frontend/images/logo/favicon-two.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.21.0/tabler-icons.min.css"
        integrity="sha512-XrgoTBs7P5YtpkeKqKOKkruURsawIaRrhe8QrcWeMnFeyRZiOcRNjBAX+AQeXOvx9/9fSY32dVct1PccRoCICQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/dashboard.css') }}">
</head>

<body>
    <div class="side-overlay"></div>

    <section class="dashboard">
        <div class="dashboard__inner d-flex">
            @include('frontend.dashboard.layouts.sidebar')

            <div class="dashboard-body">
                <div class="dashboard-nav bg-white flx-between gap-md-3 gap-2">
                    <div class="dashboard-nav__left flx-align gap-md-3 gap-2">
                        <button type="button" class="icon-btn bar-icon text-heading bg-gray-seven flx-center" aria-label="{{ __('Open menu') }}">
                            <i class="las la-bars"></i>
                        </button>
                        <button type="button" class="icon-btn arrow-icon text-heading bg-gray-seven flx-center" aria-label="{{ __('Collapse menu') }}">
                            <img src="{{ asset('assets/frontend/images/icons/angle-right.svg') }}" alt="">
                        </button>
                        <form action="{{ route('products.index') }}" method="GET" class="search-input d-sm-block d-none">
                            <span class="icon">
                                <img src="{{ asset('assets/frontend/images/icons/search-dark.svg') }}" alt="">
                            </span>
                            <input type="search" name="q" class="common-input common-input--md common-input--bg pill w-100" placeholder="{{ __('Search products...') }}">
                        </form>
                    </div>

                    <div class="dashboard-nav__right">
                        <div class="header-right flx-align">
                            <div class="header-right__inner gap-sm-3 gap-2 flx-align d-flex">
                                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm d-none d-md-inline-flex align-items-center gap-1">
                                    <i class="ti ti-world"></i> {{ __('Visit site') }}
                                </a>

                                <div class="user-profile">
                                    <button type="button" class="user-profile__button flex-align" aria-label="{{ __('Account menu') }}">
                                        <span class="user-profile__thumb">
                                            <img src="{{ auth()->user()->avatarUrl() }}" class="cover-img" alt="{{ auth()->user()->name }}">
                                        </span>
                                    </button>
                                    <ul class="user-profile-dropdown">
                                        <li class="px-3 pb-2 mb-1 border-bottom">
                                            <strong class="d-block text-heading">{{ auth()->user()->name }}</strong>
                                            <small class="text-body">{{ auth()->user()->isAuthor() ? __('Author') : __('Customer') }}</small>
                                        </li>
                                        <li class="sidebar-list__item">
                                            <a href="{{ route('profile') }}" class="sidebar-list__link">
                                                <span class="sidebar-list__icon"><i class="ti ti-user"></i></span>
                                                <span class="text">{{ __('Profile') }}</span>
                                            </a>
                                        </li>
                                        <li class="sidebar-list__item">
                                            <a href="{{ route('profile.edit') }}" class="sidebar-list__link">
                                                <span class="sidebar-list__icon"><i class="ti ti-settings"></i></span>
                                                <span class="text">{{ __('Settings') }}</span>
                                            </a>
                                        </li>
                                        <li class="sidebar-list__item">
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="sidebar-list__link w-100 border-0 bg-transparent">
                                                    <span class="sidebar-list__icon"><i class="ti ti-logout"></i></span>
                                                    <span class="text">{{ __('Logout') }}</span>
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>

                                @include('frontend.partials.language-switcher')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-body__content">
                    @if (session('toast') || session('status') === 'password-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('toast') ?? __('Password updated successfully.') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <div class="dashboard-footer bottom-footer-two mt-32 border-0 bg-white">
                    <div class="bottom-footer__inner flx-between gap-3">
                        <p class="bottom-footer__text font-14">{{ __('Copyright') }} &copy; {{ date('Y') }} DigiMart. {{ __('All rights reserved.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/frontend/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/boostrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/countdown.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/apexchart.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/marquee.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/infiniteslidev2.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
