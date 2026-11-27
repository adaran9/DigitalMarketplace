@extends('admin.layouts.master')

@section('title', __('Dashboard'))

@section('content')
    @php
        $cards = [
            [__('Platform balance'), '$'.number_format($stats['commission'], 2), 'ti-building-bank', 'green', route('admin.revenue.index')],
            [__('Gross sales'), '$'.number_format($stats['revenue'], 2), 'ti-currency-dollar', 'azure', route('admin.orders.index', ['status' => 'paid'])],
            [__('Paid Orders'), number_format($stats['orders']), 'ti-receipt', 'blue', route('admin.orders.index')],
            [__('Users'), number_format($stats['customers']).' · '.$stats['authors'].' '.__('authors'), 'ti-users', 'purple', route('admin.users.index')],
            [__('Live Products'), number_format($stats['products']), 'ti-package', 'teal', route('admin.products.index', ['status' => 'approved'])],
            [__('Awaiting Review'), number_format($stats['pending']), 'ti-hourglass', 'yellow', route('admin.products.index', ['status' => 'pending'])],
            [__('Unread Messages'), number_format($stats['unread']), 'ti-mail', 'red', route('admin.messages.index')],
        ];
    @endphp
    <div class="row row-deck row-cards mb-3">
        @foreach ($cards as [$label, $value, $icon, $color, $url])
            <div class="col-sm-6 col-lg-4">
                <a href="{{ $url }}" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-{{ $color }} text-white avatar"><i class="ti {{ $icon }} fs-2"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium fs-3">{{ $value }}</div>
                                <div class="text-secondary">{{ $label }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ __('Latest orders') }}</h3><div class="card-actions"><a href="{{ route('admin.orders.index') }}">{{ __('View all') }}</a></div></div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th></tr></thead>
                        <tbody>
                            @forelse ($latestOrders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a><div class="small text-secondary">{{ $order->created_at->diffForHumans() }}</div></td>
                                    <td>{{ $order->name }}</td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>@include('admin.partials.status', ['status' => $order->status])</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-secondary text-center py-4">{{ __('No orders yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ __('Awaiting review') }}</h3><div class="card-actions"><a href="{{ route('admin.products.index', ['status' => 'pending']) }}">{{ __('View all') }}</a></div></div>
                <div class="list-group list-group-flush">
                    @forelse ($pendingProducts as $product)
                        <div class="list-group-item">
                            <div class="row align-items-center g-2">
                                <div class="col-auto"><img src="{{ $product->thumbnailUrl() }}" class="table-thumb" alt=""></div>
                                <div class="col text-truncate">
                                    <div class="text-truncate">{{ $product->title }}</div>
                                    <div class="small text-secondary">{{ __('by') }} {{ $product->author->name }}</div>
                                </div>
                                <div class="col-auto">@include('admin.products.partials.moderate', ['product' => $product])</div>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-secondary text-center py-4">{{ __('Nothing to review.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
