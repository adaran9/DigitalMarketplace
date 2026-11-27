@php
    $admin = auth('admin')->user();
    $pending = \App\Models\Product::where('status', 'pending')->count();
    $unread = \App\Models\ContactMessage::whereNull('read_at')->count();
    $applications = \App\Models\AuthorApplication::where('status', 'pending')->count();
    $payouts = \App\Models\WalletTransaction::where('type', 'withdrawal')->where('status', 'pending')->count();
    $nav = [
        ['admin.dashboard', 'admin.dashboard', 'ti-layout-dashboard', __('Dashboard'), 0],
        ['admin.products.index', 'admin.products.*', 'ti-package', __('Products'), $pending],
        ['admin.revenue.index', 'admin.revenue.*', 'ti-chart-line', __('Revenue'), 0],
        ['admin.orders.index', 'admin.orders.*', 'ti-receipt', __('Orders'), 0],
        ['admin.withdrawals.index', 'admin.withdrawals.*', 'ti-cash', __('Withdrawals'), $payouts],
        ['admin.author-applications.index', 'admin.author-applications.*', 'ti-user-check', __('Author Applications'), $applications],
        ['admin.users.index', 'admin.users.*', 'ti-users', __('Users'), 0],
        ['admin.messages.index', 'admin.messages.*', 'ti-mail', __('Messages'), $unread],
        ['admin.newsletter.index', 'admin.newsletter.*', 'ti-news', __('Newsletter'), 0],
        ['admin.profile.edit', 'admin.profile.*', 'ti-user-cog', __('My Profile'), 0],
    ];
@endphp
<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">DigiMart <small class="text-secondary fw-normal">Admin</small></a>
        </h1>

        <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="{{ __('Account menu') }}">
                    <span class="avatar avatar-sm">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    @include('admin.partials.account-menu')
                </div>
            </div>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @foreach ($nav as [$route, $match, $icon, $label, $badge])
                    <li class="nav-item {{ request()->routeIs($match) ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route($route) }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti {{ $icon }}"></i></span>
                            <span class="nav-link-title">{{ $label }}</span>
                            @if ($badge)<span class="badge bg-red text-red-fg ms-auto">{{ $badge }}</span>@endif
                        </a>
                    </li>
                @endforeach
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-external-link"></i></span>
                        <span class="nav-link-title">{{ __('View site') }}</span>
                    </a>
                </li>
            </ul>

            <div class="mt-auto p-3 d-none d-lg-block border-top border-secondary-subtle">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="avatar avatar-sm">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                    <div class="text-truncate">
                        <div class="text-white">{{ $admin->name }}</div>
                        <div class="small text-secondary text-truncate">{{ $admin->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100"><i class="ti ti-logout me-1"></i>{{ __('Logout') }}</button>
                </form>
            </div>
        </div>
    </div>
</aside>
