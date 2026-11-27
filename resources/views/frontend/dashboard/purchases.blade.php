@extends('frontend.dashboard.layouts.master')

@section('title', __('My Purchases'))

@section('content')
    <div class="dash-card">
        <div class="dash-card__title">
            <h5>{{ __('My Purchases') }}</h5>
        </div>

        @forelse ($orders as $order)
            <div class="border rounded-3 p-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <a href="{{ route('checkout.success', $order) }}" class="fw-700 text-heading">{{ $order->number }}</a>
                        <small class="text-body ms-2">{{ $order->created_at->format('d M Y, H:i') }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-badge status-badge--{{ $order->status }}">{{ __($order->status) }}</span>
                        <strong>${{ number_format($order->total, 2) }}</strong>
                    </div>
                </div>
                @foreach ($order->items as $item)
                    <div class="d-flex align-items-center gap-3 py-2 border-top">
                        @if ($item->product)
                            <img src="{{ $item->product->thumbnailUrl() }}" alt="" class="dash-thumb">
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <div class="text-heading fw-500 text-truncate">{{ $item->title }}</div>
                            <small class="text-body">${{ number_format($item->price, 2) }}</small>
                        </div>
                        @if ($order->isPaid() && $item->product)
                            <a href="{{ route('products.show', $item->product) }}" class="row-action flex-shrink-0"><i class="ti ti-eye"></i><span>{{ __('View') }}</span></a>
                        @endif
                    </div>
                @endforeach
            </div>
        @empty
            <div class="text-center py-5">
                <i class="ti ti-shopping-bag font-48 text-body"></i>
                <p class="text-body mt-2">{{ __('You have no orders yet.') }}</p>
                <a href="{{ route('products.index') }}" class="btn btn-main">{{ __('Browse products') }}</a>
            </div>
        @endforelse

        {{ $orders->links('frontend.partials.pagination') }}
    </div>
@endsection
