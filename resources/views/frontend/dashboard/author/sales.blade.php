@extends('frontend.dashboard.layouts.master')

@section('title', __('Sales'))

@section('content')
    <div class="d-flex flex-wrap gap-3 mb-4">
        <div class="kpi kpi--inline"><span class="kpi__label">{{ __('All-time earnings') }}</span><strong class="kpi__value">${{ number_format($totalEarnings, 2) }}</strong>
            <span class="font-13 text-body">{{ __(':share% of $:gross sales', ['share' => round(config('payments.author_share') * 100), 'gross' => number_format($grossSales, 2)]) }}</span></div>
        <div class="kpi kpi--inline"><span class="kpi__label">{{ __('All-time items sold') }}</span><strong class="kpi__value">{{ number_format($totalSales) }}</strong></div>
    </div>

    @include('frontend.dashboard.partials.sales-analytics', ['netLabel' => __('Your earnings'), 'route' => 'author.sales'])

    <div class="dash-card">
        <div class="dash-card__title"><h5>{{ __('Sales history') }}</h5></div>
        @if ($sales->isEmpty())
            <p class="text-body mb-0">{{ __('No sales yet.') }}</p>
        @else
            <table class="dash-table">
                <thead>
                    <tr><th>{{ __('Product') }}</th><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Date') }}</th><th>{{ __('Price') }}</th><th>{{ __('Your earning') }}</th></tr>
                </thead>
                <tbody>
                    @foreach ($sales as $sale)
                        <tr>
                            <td class="dash-table__main" data-label=""><span class="text-heading fw-500">{{ $sale->title }}</span></td>
                            <td data-label="{{ __('Order') }}">{{ $sale->order->number }}</td>
                            <td data-label="{{ __('Customer') }}">{{ $sale->order->name }}</td>
                            <td data-label="{{ __('Date') }}">{{ $sale->order->paid_at?->format('d M Y') }}</td>
                            <td data-label="{{ __('Price') }}">${{ number_format($sale->price, 2) }}</td>
                            <td data-label="{{ __('Your earning') }}"><strong>${{ number_format($sale->author_earning, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $sales->links('frontend.partials.pagination') }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/js/sales-chart.js') }}"></script>
@endpush
