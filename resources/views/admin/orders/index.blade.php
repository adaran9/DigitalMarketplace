@extends('admin.layouts.master')

@section('title', __('Orders'))

@section('content')
    @include('admin.partials.filters', [
        'route' => 'admin.orders.index', 'param' => 'status',
        'tabs' => ['' => __('All'), 'paid' => __('paid'), 'pending' => __('pending'), 'failed' => __('failed'), 'cancelled' => __('cancelled')],
    ])
    <div class="card">
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Items') }}</th><th>{{ __('Total') }}</th><th>{{ __('Gateway') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
                            <td>{{ $order->name }}<div class="small text-secondary">{{ $order->email }}</div></td>
                            <td>{{ $order->items_count }}</td>
                            <td class="text-nowrap">${{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->payment_driver }}</td>
                            <td>@include('admin.partials.status', ['status' => $order->status])</td>
                            <td class="text-nowrap">{{ $order->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('No orders yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $orders->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
