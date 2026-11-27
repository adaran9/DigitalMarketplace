<a href="{{ route('admin.profile.edit') }}" class="dropdown-item"><i class="ti ti-user-cog me-2"></i>{{ __('My Profile') }}</a>
<div class="dropdown-divider"></div>
<form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button type="submit" class="dropdown-item"><i class="ti ti-logout me-2"></i>{{ __('Logout') }}</button>
</form>
