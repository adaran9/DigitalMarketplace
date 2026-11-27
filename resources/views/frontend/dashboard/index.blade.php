@extends('frontend.dashboard.layouts.master')

@section('title', __('Dashboard'))

@section('content')
    <div class="welcome-balance mt-2 mb-40 flx-between gap-2">
        <div class="welcome-balance__left">
            <h4 class="welcome-balance__title mb-0">{{ __('Welcome back, :name!', ['name' => $user->name]) }}</h4>
        </div>
        <a href="{{ route('wallet.index') }}" class="welcome-balance__right flx-align gap-2" title="{{ __('Open wallet') }}">
            <span class="welcome-balance__text fw-500 text-heading">{{ __('Wallet balance:') }}</span>
            <h4 class="welcome-balance__balance mb-0">${{ number_format((float) $user->balance, 2) }}</h4>
        </a>
    </div>

    @php
        $widgets = isset($author)
            ? [
                ['green', 'ti-package', $author['products'], __('My Products'), __(':n pending review', ['n' => $author['pending']])],
                ['orange', 'ti-currency-dollar', '$'.number_format($author['earnings'], 2), __('Total Earnings'), __(':share% of $:gross sales', ['share' => round(config('payments.author_share') * 100), 'gross' => number_format($author['gross'], 2)])],
                ['blue', 'ti-chart-bar', number_format($author['sales']), __('Total Sales'), null],
                ['red', 'ti-shopping-bag', number_format($buyer['items']), __('Items Purchased'), null],
            ]
            : [
                ['green', 'ti-shopping-bag', number_format($buyer['items']), __('Items Purchased'), null],
                ['orange', 'ti-currency-dollar', '$'.number_format($buyer['spent'], 2), __('Total Spent'), null],
                ['blue', 'ti-receipt', number_format($buyer['orders']), __('Paid Orders'), null],
                ['red', 'ti-basket', number_format($cartCount), __('Items in Cart'), null],
            ];
    @endphp

    <div class="row gy-4 mb-4">
        @foreach ($widgets as [$color, $icon, $value, $label, $hint])
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-widget {{ $color }}">
                    <span class="dashboard-widget__icon"><i class="ti {{ $icon }}"></i></span>
                    <div class="dashboard-widget__content flx-between gap-1 align-items-end">
                        <div>
                            <h4 class="dashboard-widget__number mb-1 mt-3">{{ $value }}</h4>
                            <span class="dashboard-widget__text font-14">{{ $label }}</span>
                            @if ($hint)<small class="d-block opacity-75">{{ $hint }}</small>@endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @unless ($user->isAuthor())
        <div class="dash-card d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="mb-1">{{ __('Want to sell your own products?') }}</h5>
                <p class="mb-0 text-body">{{ __('Become an author and earn from every sale.') }}</p>
            </div>
            @if ($user->latestAuthorApplication?->isPending())
                <span class="status-badge status-badge--pending">{{ __('Application under review') }}</span>
            @else
                <a href="{{ route('author-application.show') }}" class="btn btn-main">{{ __('Apply to become an Author') }}</a>
            @endif
        </div>
    @endunless

    <div class="row gy-4">
        <div class="{{ isset($recentSales) ? 'col-xl-6' : 'col-12' }}">
            <div class="dash-card h-100">
                <div class="dash-card__title">
                    <h5>{{ __('Recent Orders') }}</h5>
                    <a href="{{ route('dashboard.purchases') }}" class="font-14 text-main">{{ __('View all') }}</a>
                </div>
                @include('frontend.dashboard.partials.orders-table', ['orders' => $recentOrders])
            </div>
        </div>

        @isset($recentSales)
            <div class="col-xl-6">
                <div class="dash-card h-100">
                    <div class="dash-card__title">
                        <h5>{{ __('Recent Sales') }}</h5>
                        <a href="{{ route('author.sales') }}" class="font-14 text-main">{{ __('View all') }}</a>
                    </div>
                    @forelse ($recentSales as $sale)
                        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                            <div class="min-w-0">
                                <div class="text-heading fw-500 text-truncate">{{ $sale->title }}</div>
                                <small class="text-body">{{ $sale->order->number }} · {{ $sale->order->paid_at?->diffForHumans() }}</small>
                            </div>
                            <strong class="text-nowrap">${{ number_format($sale->price, 2) }}</strong>
                        </div>
                    @empty
                        <p class="text-body mb-0">{{ __('No sales yet.') }}</p>
                    @endforelse
                </div>
            </div>
        @endisset
    </div>
@endsection
