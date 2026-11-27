{{-- User dropdown items (desktop + mobile). --}}
@auth
    <li><span class="dropdown-item-text fw-600 text-heading">{{ auth()->user()->name }}</span></li>
    <li><a class="dropdown-item" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('profile') }}">{{ __('Profile') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Settings') }}</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item">{{ __('Logout') }}</button>
        </form>
    </li>
@else
    <li><a class="dropdown-item" href="{{ route('login') }}">{{ __('Login') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('register') }}">{{ __('Sign Up') }}</a></li>
@endauth
