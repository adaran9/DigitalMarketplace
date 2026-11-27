@extends('frontend.dashboard.layouts.master')

@section('title', __('Profile'))

@section('content')
    <div class="dash-card">
        <div class="d-flex flex-wrap align-items-center gap-4">
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="avatar-lg">
            <div class="flex-grow-1">
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="text-body mb-2">{{ $user->email }}</p>
                <span class="status-badge status-badge--approved">{{ $user->isAuthor() ? __('Author') : __('Customer') }}</span>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn btn-main"><i class="ti ti-edit"></i> {{ __('Edit profile') }}</a>
        </div>
    </div>

    <div class="row gy-4 mt-1">
        <div class="col-lg-5">
            <div class="dash-card h-100">
                <h5 class="mb-3">{{ __('Details') }}</h5>
                <dl class="row mb-0">
                    <dt class="col-5 text-body fw-500">{{ __('Country') }}</dt><dd class="col-7">{{ $user->country ?: '—' }}</dd>
                    <dt class="col-5 text-body fw-500">{{ __('City') }}</dt><dd class="col-7">{{ $user->city ?: '—' }}</dd>
                    <dt class="col-5 text-body fw-500">{{ __('Address') }}</dt><dd class="col-7">{{ $user->address ?: '—' }}</dd>
                    <dt class="col-5 text-body fw-500">{{ __('Member since') }}</dt><dd class="col-7">{{ $user->created_at->format('M Y') }}</dd>
                    <dt class="col-5 text-body fw-500">{{ __('Orders') }}</dt><dd class="col-7">{{ $user->orders_count }}</dd>
                    @if ($user->isAuthor())
                        <dt class="col-5 text-body fw-500">{{ __('Products') }}</dt><dd class="col-7">{{ $user->products_count }}</dd>
                        <dt class="col-5 text-body fw-500">{{ __('Total sales') }}</dt><dd class="col-7">{{ number_format($user->total_sales) }}</dd>
                    @endif
                </dl>
            </div>
        </div>
        @if ($user->isAuthor())
            <div class="col-lg-7">
                <div class="dash-card h-100">
                    <div class="dash-card__title">
                        <h5>{{ __('Published products') }}</h5>
                        <a href="{{ route('author.products.index') }}" class="font-14 text-main">{{ __('Manage') }}</a>
                    </div>
                    <div class="row g-3">
                        @forelse ($products as $product)
                            <div class="col-sm-6">
                                <a href="{{ route('products.show', $product) }}" class="d-flex align-items-center gap-2 text-heading">
                                    <img src="{{ $product->thumbnailUrl() }}" class="dash-thumb" alt="">
                                    <span class="text-truncate">{{ $product->title }}</span>
                                </a>
                            </div>
                        @empty
                            <p class="text-body mb-0">{{ __('No published products yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
