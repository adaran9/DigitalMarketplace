@if ($orders->isEmpty())
    <div class="text-center py-4">
        <p class="text-body mb-3">{{ __('You have no orders yet.') }}</p>
        <a href="{{ route('products.index') }}" class="btn btn-main btn-sm">{{ __('Browse products') }}</a>
    </div>
@else
    <table class="dash-table">
        <thead>
            <tr>
                <th>{{ __('Order') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Items') }}</th>
                <th>{{ __('Total') }}</th>
                <th>{{ __('Status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td data-label="{{ __('Order') }}"><a href="{{ route('checkout.success', $order) }}" class="text-main fw-600">{{ $order->number }}</a></td>
                    <td data-label="{{ __('Date') }}">{{ $order->created_at->format('d M Y') }}</td>
                    <td data-label="{{ __('Items') }}">{{ $order->items_count ?? $order->items->count() }}</td>
                    <td data-label="{{ __('Total') }}">${{ number_format($order->total, 2) }}</td>
                    <td data-label="{{ __('Status') }}"><span class="status-badge status-badge--{{ $order->status }}">{{ __($order->status) }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
