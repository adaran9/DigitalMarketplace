{{-- Main navigation items, shared by the desktop header and the mobile menu. --}}
<li class="nav-menu__item">
    <a href="{{ route('home') }}" class="nav-menu__link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Home') }}</a>
</li>
<li class="nav-menu__item">
    <a href="{{ route('products.index') }}" class="nav-menu__link {{ request()->routeIs('products.*') ? 'active' : '' }}">{{ __('Products') }}</a>
</li>
<li class="nav-menu__item has-submenu">
    <a href="javascript:void(0)" class="nav-menu__link">{{ __('Pages') }}</a>
    <ul class="nav-submenu">
        @auth
            <li class="nav-submenu__item"><a href="{{ route('dashboard') }}" class="nav-submenu__link">{{ __('Dashboard') }}</a></li>
            <li class="nav-submenu__item"><a href="{{ route('profile') }}" class="nav-submenu__link">{{ __('My Profile') }}</a></li>
        @else
            <li class="nav-submenu__item"><a href="{{ route('login') }}" class="nav-submenu__link">{{ __('Login') }}</a></li>
            <li class="nav-submenu__item"><a href="{{ route('register') }}" class="nav-submenu__link">{{ __('Register') }}</a></li>
        @endauth
    </ul>
</li>
<li class="nav-menu__item">
    <a href="{{ route('blog.index') }}" class="nav-menu__link {{ request()->routeIs('blog.*') ? 'active' : '' }}">{{ __('Blog') }}</a>
</li>
<li class="nav-menu__item">
    <a href="{{ route('contact') }}" class="nav-menu__link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('Contact') }}</a>
</li>
