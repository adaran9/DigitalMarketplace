{{-- Sales analytics (author dashboard / theme styles). Same data contract as admin.partials.sales-analytics. --}}
@php
    $periods = \App\Services\Finance\Analytics\AbstractSalesMetrics::PERIODS;
    $metricLabels = ['net' => $netLabel, 'gross' => __('Gross sales'), 'sales' => __('Items sold')];
    $money = fn ($v) => '$'.number_format($v, 2);
    $kpiDefs = [
        ['net', $netLabel, $money, 'ti-wallet'], ['gross', __('Gross sales'), $money, 'ti-shopping-cart'], ['sales', __('Items sold'), fn ($v) => number_format($v), 'ti-package'],
        ['aov', __('Avg. sale value'), $money, 'ti-receipt'], ['customers', __('Customers'), fn ($v) => number_format($v), 'ti-users'],
    ];
    $bucketWord = ['30d' => __('Day'), '90d' => __('Week of'), '12m' => __('Month')][$period];
@endphp
<div class="dash-card mb-4" data-sales-analytics data-points='@json($points)' data-labels='@json($metricLabels)' data-color="#2366F5" data-metric="net">
    <div class="dash-card__title">
        <h5>{{ __('Sales analytics') }}</h5>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($periods as $key => $cfg)
                <a href="{{ route($route, ['period' => $key]) }}" class="btn btn-sm {{ $period === $key ? 'btn-main' : 'btn-outline-light text-heading' }}">{{ __($cfg['label']) }}</a>
            @endforeach
        </div>
    </div>

    <div class="kpi-grid mb-2">
        @foreach ($kpiDefs as [$key, $label, $format, $icon])
            @php($k = $kpis[$key])
            <div class="kpi">
                <span class="kpi__label"><i class="ti {{ $icon }}"></i> {{ $label }}</span>
                <strong class="kpi__value">{{ $format($k['value']) }}</strong>
                @include('frontend.dashboard.partials.trend', ['change' => $k['change']])
            </div>
        @endforeach
    </div>
    <p class="font-13 text-body mb-3">{{ __('▲/▼ compare with the previous period of the same length.') }}</p>

    <div class="d-flex flex-wrap gap-2 mb-2" role="group" aria-label="{{ __('Metric') }}">
        @foreach ($metricLabels as $m => $label)
            <button type="button" class="metric-toggle {{ $m === 'net' ? 'active' : '' }}" data-metric="{{ $m }}">{{ $label }}</button>
        @endforeach
    </div>
    <div data-chart aria-label="{{ __('Sales chart') }}"></div>

    <details class="mt-3">
        <summary class="fw-600 text-heading" style="cursor:pointer">{{ __('Show data table') }}</summary>
        <div class="table-scroll mt-2">
            <table class="dash-table">
                <thead>
                    <tr><th>{{ $bucketWord }}</th><th>{{ __('Items sold') }}</th><th>{{ $netLabel }}</th><th>{{ __('Share of period total') }}</th><th>{{ __('vs previous') }}</th></tr>
                </thead>
                <tbody>
                    @foreach (array_reverse($points) as $p)
                        <tr class="{{ $p['sales'] ? '' : 'text-body' }}">
                            <td data-label="{{ $bucketWord }}">{{ $p['label'] }}</td>
                            <td data-label="{{ __('Items sold') }}">{{ $p['sales'] }}</td>
                            <td data-label="{{ $netLabel }}"><strong>{{ $money($p['net']) }}</strong></td>
                            @foreach (['net', 'gross', 'sales'] as $m)
                                <td data-label="{{ __('Share of period total') }}" data-metric-col="{{ $m }}" @if ($m !== 'net') hidden @endif>
                                    <span class="share-bar" title="{{ __(':pct% of the period total (:metric)', ['pct' => $p[$m.'_share'], 'metric' => $metricLabels[$m]]) }}"><span style="width: {{ $p[$m.'_share'] }}%"></span></span>
                                    <span class="font-13 text-body">{{ $p[$m.'_share'] }}%</span>
                                </td>
                            @endforeach
                            @foreach (['net', 'gross', 'sales'] as $m)
                                <td data-label="{{ __('vs previous') }}" data-metric-col="{{ $m }}" @if ($m !== 'net') hidden @endif>@include('frontend.dashboard.partials.trend', ['change' => $p[$m.'_change'], 'compact' => true])</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</div>

<div class="dash-card mb-4">
    <div class="dash-card__title"><h5>{{ __('Top products') }} · {{ __($periods[$period]['label']) }}</h5></div>
    @forelse ($top as $t)
        <div class="top-product">
            <div class="d-flex justify-content-between gap-3">
                <span class="text-heading fw-500 text-truncate">{{ $t['title'] }}</span>
                <span class="text-nowrap"><strong>{{ $money($t['net']) }}</strong> <span class="text-body font-13">· {{ $t['sales'] }} {{ __('sold') }}</span></span>
            </div>
            <div class="d-flex align-items-center gap-2 mt-1">
                <span class="share-bar flex-grow-1"><span style="width: {{ $t['share'] }}%"></span></span>
                <span class="font-13 text-body" style="width: 48px">{{ $t['share'] }}%</span>
            </div>
        </div>
    @empty
        <p class="text-body mb-0">{{ __('No sales in this period.') }}</p>
    @endforelse
</div>
