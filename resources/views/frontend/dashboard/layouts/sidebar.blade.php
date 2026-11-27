@php
    $user = auth()->user();
    $items = [
        ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'ti-layout-dashboard', 'label' => __('Dashboard')],
        ['route' => 'dashboard.purchases', 'match' => 'dashboard.purchases', 'icon' => 'ti-shopping-bag', 'label' => __('My Purchases')],
        ['route' => 'wallet.index', 'match' => 'wallet.*', 'icon' => 'ti-wallet', 'label' => __('Wallet')],
    ];
    if ($user->isAuthor()) {
        $items[] = ['route' => 'author.products.index', 'match' => 'author.products.*', 'icon' => 'ti-package', 'label' => __('My Products')];
        $items[] = ['route' => 'author.products.create', 'match' => 'author.products.create', 'icon' => 'ti-square-plus', 'label' => __('Upload Product')];
        $items[] = ['route' => 'author.sales', 'match' => 'author.sales', 'icon' => 'ti-chart-bar', 'label' => __('Sales')];
    }
    $items[] = ['route' => 'profile', 'match' => 'profile', 'icon' => 'ti-user', 'label' => __('Profile')];
    $items[] = ['route' => 'profile.edit', 'match' => 'profile.edit', 'icon' => 'ti-settings', 'label' => __('Settings')];
@endphp
<div class="dashboard-sidebar">
    <button type="button" class="dashboard-sidebar__close d-lg-none d-flex" aria-label="{{ __('Close menu') }}"><i class="las la-times"></i></button>
    <div class="dashboard-sidebar__inner">
        <a href="{{ route('home') }}" class="logo mb-48">
            <img src="{{ asset('assets/frontend/images/logo/logo.png') }}" alt="DigiMart" class="white-version">
        </a>
        <a href="{{ route('home') }}" class="logo logo_icon favicon mb-48">
            <img src="{{ asset('assets/frontend/images/thumbs/dashboard_sidebar_icon.png') }}" alt="DigiMart">
        </a>

        <ul class="sidebar-list">
            @foreach ($items as $item)
                @php($active = $item['match'] === 'author.products.*'
                    ? request()->routeIs('author.products.index', 'author.products.edit')
                    : request()->routeIs($item['match']))
                <li class="sidebar-list__item {{ $active ? 'activePage' : '' }}">
                    <a href="{{ route($item['route']) }}" class="sidebar-list__link" title="{{ $item['label'] }}">
                        <span class="sidebar-list__icon"><i class="ti {{ $item['icon'] }}"></i></span>
                        <span class="text">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach

            @unless ($user->isAuthor())
                @php($app = $user->latestAuthorApplication)
                <li class="sidebar-list__item {{ request()->routeIs('author-application.show') ? 'activePage' : '' }}">
                    <a href="{{ route('author-application.show') }}" class="sidebar-list__link" title="{{ __('Become an Author') }}">
                        <span class="sidebar-list__icon"><i class="ti ti-rocket"></i></span>
                        <span class="text">{{ $app?->isPending() ? __('Application pending') : __('Become an Author') }}</span>
                    </a>
                </li>
            @endunless

            <li class="sidebar-list__item">
                <a href="{{ route('home') }}" class="sidebar-list__link" title="{{ __('Back to site') }}">
                    <span class="sidebar-list__icon"><i class="ti ti-arrow-back-up"></i></span>
                    <span class="text">{{ __('Back to site') }}</span>
                </a>
            </li>
            <li class="sidebar-list__item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-list__link w-100 border-0 bg-transparent" title="{{ __('Logout') }}">
                        <span class="sidebar-list__icon"><i class="ti ti-logout"></i></span>
                        <span class="text">{{ __('Logout') }}</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
