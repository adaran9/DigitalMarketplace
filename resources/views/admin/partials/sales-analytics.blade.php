{{--
    Sales analytics (admin / Tabler).
    @param string $period  @param array $kpis  @param array $points  @param array $top
    @param string $netLabel  e.g. "Commission"   @param string $route  route name for period links
--}}
@php
    $periods = \App\Services\Finance\Analytics\AbstractSalesMetrics::PERIODS;
    $metricLabels = ['net' => $netLabel, 'gross' => __('Gross sales'), 'sales' => __('Items sold')];
    $money = fn ($v) => '$'.number_format($v, 2);
    $kpiDefs = [
        ['net', $netLabel, $money], ['gross', __('Gross sales'), $money], ['sales', __('Items sold'), fn ($v) => number_format($v)],
        ['aov', __('Avg. sale value'), $money], ['customers', __('Customers'), fn ($v) => number_format($v)],
    ];
    $bucketWord = ['30d' => __('Day'), '90d' => __('Week of'), '12m' => __('Month')][$period];
@endphp
<div class="card mb-3" data-sales-analytics data-points='@json($points)' data-labels='@json($metricLabels)' data-color="#206bc4" data-metric="net">
    <div class="card-header flex-wrap gap-2">
        <h3 class="card-title">{{ __('Sales analytics') }}</h3>
        <div class="btn-group ms-auto" role="group" aria-label="{{ __('Period') }}">
            @foreach ($periods as $key => $cfg)
                <a href="{{ route($route, ['period' => $key]) }}" class="btn btn-sm {{ $period === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ __($cfg['label']) }}</a>
            @endforeach
        </div>
    </div>

    <div class="card-body border-bottom">
        <div class="row g-3">
            @foreach ($kpiDefs as [$key, $label, $format])
                @php($k = $kpis[$key])
                <div class="col-6 col-md-4 col-xl">
                    <div class="text-secondary small">{{ $label }}</div>
                    <div class="fs-2 fw-bold lh-sm">{{ $format($k['value']) }}</div>
                    @include('admin.partials.trend', ['change' => $k['change']])
                </div>
            @endforeach
        </div>
        <div class="small text-secondary mt-2">{{ __('▲/▼ compare with the previous period of the same length.') }}</div>
    </div>

    <div class="card-body">
        <div class="btn-group mb-2" role="group" aria-label="{{ __('Metric') }}">
            @foreach ($metricLabels as $m => $label)
                <button type="button" class="btn btn-sm btn-outline-primary {{ $m === 'net' ? 'active' : '' }}" data-metric="{{ $m }}">{{ $label }}</button>
            @endforeach
        </div>
        <div data-chart aria-label="{{ __('Sales chart') }}"></div>
    </div>

    <div class="table-responsive" style="max-height: 360px">
        <table class="table card-table table-vcenter table-sm">
            <thead class="sticky-top bg-body">
                <tr>
                    <th>{{ $bucketWord }}</th><th class="text-end">{{ __('Items sold') }}</th><th class="text-end">{{ __('Gross sales') }}</th><th class="text-end">{{ $netLabel }}</th>
                    <th style="min-width: 190px">{{ __('Share of period total') }}</th><th class="text-end">{{ __('vs previous') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach (array_reverse($points) as $p)
                    <tr class="{{ $p['sales'] ? '' : 'text-secondary' }}">
                        <td class="text-nowrap">{{ $p['label'] }}</td>
                        <td class="text-end">{{ $p['sales'] }}</td>
                        <td class="text-end text-nowrap">{{ $money($p['gross']) }}</td>
                        <td class="text-end text-nowrap fw-bold">{{ $money($p['net']) }}</td>
                        @foreach (['net', 'gross', 'sales'] as $m)
                            <td data-metric-col="{{ $m }}" @if ($m !== 'net') hidden @endif>
                                <div class="d-flex align-items-center gap-2" title="{{ __(':pct% of the period total (:metric)', ['pct' => $p[$m.'_share'], 'metric' => $metricLabels[$m]]) }}">
                                    <div class="progress progress-sm flex-grow-1"><div class="progress-bar" style="width: {{ $p[$m.'_share'] }}%"></div></div>
                                    <span class="small text-secondary text-nowrap" style="width: 42px">{{ $p[$m.'_share'] }}%</span>
                                </div>
                            </td>
                        @endforeach
                        @foreach (['net', 'gross', 'sales'] as $m)
                            <td class="text-end" data-metric-col="{{ $m }}" @if ($m !== 'net') hidden @endif>@include('admin.partials.trend', ['change' => $p[$m.'_change'], 'compact' => true])</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h3 class="card-title">{{ __('Top products') }} · {{ __($periods[$period]['label']) }}</h3></div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead><tr><th>{{ __('Product') }}</th><th class="text-end">{{ __('Items sold') }}</th><th class="text-end">{{ $netLabel }}</th><th style="min-width: 180px">{{ __('Share of :metric', ['metric' => mb_strtolower($netLabel)]) }}</th></tr></thead>
            <tbody>
                @forelse ($top as $t)
                    <tr>
                        <td>{{ $t['title'] }}</td>
                        <td class="text-end">{{ $t['sales'] }}</td>
                        <td class="text-end text-nowrap fw-bold">{{ $money($t['net']) }}</td>
                        <td><div class="d-flex align-items-center gap-2"><div class="progress progress-sm flex-grow-1"><div class="progress-bar bg-green" style="width: {{ $t['share'] }}%"></div></div><span class="small text-secondary" style="width: 42px">{{ $t['share'] }}%</span></div></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">{{ __('No sales in this period.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
