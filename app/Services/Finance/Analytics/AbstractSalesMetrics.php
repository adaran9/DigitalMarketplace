<?php

namespace App\Services\Finance\Analytics;

use App\Contracts\Finance\SalesMetricsInterface;
use App\Enums\OrderStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Sales analytics over paid order items. Subclasses decide WHICH sales count (scope)
 * and WHAT "net" means for the viewer (platform commission vs. author earning).
 *
 *   gross = price paid by customers · sales = items sold · net = see netExpression()
 */
abstract class AbstractSalesMetrics implements SalesMetricsInterface
{
    public const PERIODS = [
        '30d' => ['label' => 'Last 30 days', 'bucket' => 'day', 'count' => 30],
        '90d' => ['label' => 'Last 90 days', 'bucket' => 'week', 'count' => 13],
        '12m' => ['label' => 'Last 12 months', 'bucket' => 'month', 'count' => 12],
    ];

    /** SQL expression for the viewer's money per order item. */
    abstract protected function netExpression(): string;

    /** Restrict the base query to the sales this viewer may see. */
    abstract protected function applyScope(Builder $query): void;

    public static function normalizePeriod(?string $period): string
    {
        return array_key_exists((string) $period, self::PERIODS) ? $period : '12m';
    }

    public function summary(string $period): array
    {
        [$from, $to, $prevFrom, $prevTo] = $this->window($period);
        $current = $this->totals($from, $to);
        $previous = $this->totals($prevFrom, $prevTo);

        return collect($current)->map(fn ($value, $key) => [
            'value' => $value,
            'previous' => $previous[$key],
            'change' => $this->percentChange($value, $previous[$key]),
        ])->all();
    }

    public function series(string $period): array
    {
        $cfg = self::PERIODS[$period];
        [$from, $to] = $this->window($period);

        $rows = $this->base($from, $to)
            ->selectRaw("{$this->bucketExpression($cfg['bucket'])} as bucket, COUNT(*) as sales, SUM(order_items.price) as gross, SUM({$this->netExpression()}) as net")
            ->groupBy('bucket')->get()->keyBy('bucket');

        $points = [];
        for ($i = 0; $i < $cfg['count']; $i++) {
            $date = $this->bucketStart($from, $cfg['bucket'], $i);
            $row = $rows[$this->bucketKey($date, $cfg['bucket'])] ?? null;
            $points[] = [
                'label' => $date->translatedFormat($cfg['bucket'] === 'month' ? 'M Y' : 'd M'),
                'sales' => (int) ($row->sales ?? 0),
                'gross' => round((float) ($row->gross ?? 0), 2),
                'net' => round((float) ($row->net ?? 0), 2),
            ];
        }

        return $this->withShareAndChange($points);
    }

    public function topProducts(string $period, int $limit = 5): array
    {
        [$from, $to] = $this->window($period);
        $total = (float) $this->base($from, $to)->sum(DB::raw($this->netExpression()));

        return $this->base($from, $to)
            ->selectRaw("order_items.product_id, MAX(order_items.title) as title, COUNT(*) as sales, SUM(order_items.price) as gross, SUM({$this->netExpression()}) as net")
            ->groupBy('order_items.product_id')->orderByDesc('net')->limit($limit)->get()
            ->map(fn ($r) => [
                'product_id' => $r->product_id,
                'title' => $r->title,
                'sales' => (int) $r->sales,
                'gross' => round((float) $r->gross, 2),
                'net' => round((float) $r->net, 2),
                'share' => $total > 0 ? round($r->net / $total * 100, 1) : 0,
            ])->all();
    }

    /** [from, to, previousFrom, previousTo]: current window and the equally long one before it. */
    protected function window(string $period): array
    {
        $cfg = self::PERIODS[$period];
        $now = CarbonImmutable::now();
        $start = match ($cfg['bucket']) {
            'day' => $now->startOfDay()->subDays($cfg['count'] - 1),
            'week' => $now->startOfWeek()->subWeeks($cfg['count'] - 1),
            'month' => $now->startOfMonth()->subMonths($cfg['count'] - 1),
        };
        $length = $start->diffInSeconds($now);

        return [$start, $now, $start->subSeconds($length), $start];
    }

    protected function base($from, $to): Builder
    {
        $query = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', OrderStatus::Paid->value)
            ->whereBetween('orders.paid_at', [$from, $to]);
        $this->applyScope($query);

        return $query;
    }

    private function totals($from, $to): array
    {
        $r = $this->base($from, $to)
            ->selectRaw("COUNT(*) as sales, COALESCE(SUM(order_items.price),0) as gross, COALESCE(SUM({$this->netExpression()}),0) as net, COUNT(DISTINCT orders.user_id) as customers")
            ->first();
        $sales = (int) $r->sales;

        return [
            'net' => round((float) $r->net, 2),
            'gross' => round((float) $r->gross, 2),
            'sales' => $sales,
            'aov' => $sales ? round($r->gross / $sales, 2) : 0.0,
            'customers' => (int) $r->customers,
        ];
    }

    /** Adds "<metric>_share" (% of period) and "<metric>_change" (% vs previous bucket). */
    private function withShareAndChange(array $points): array
    {
        $metrics = ['net', 'gross', 'sales'];
        $totals = array_combine($metrics, array_map(fn ($m) => array_sum(array_column($points, $m)), $metrics));

        foreach ($points as $i => &$p) {
            foreach ($metrics as $m) {
                $p[$m.'_share'] = $totals[$m] > 0 ? round($p[$m] / $totals[$m] * 100, 1) : 0;
                $p[$m.'_change'] = $i > 0 ? $this->percentChange($p[$m], $points[$i - 1][$m]) : null;
            }
        }

        return $points;
    }

    private function bucketExpression(string $bucket): string
    {
        return match ($bucket) {
            'day' => "DATE_FORMAT(orders.paid_at, '%Y-%m-%d')",
            'week' => "DATE_FORMAT(DATE_SUB(DATE(orders.paid_at), INTERVAL WEEKDAY(orders.paid_at) DAY), '%Y-%m-%d')",
            'month' => "DATE_FORMAT(orders.paid_at, '%Y-%m')",
        };
    }

    private function bucketStart(CarbonImmutable $from, string $bucket, int $i): CarbonImmutable
    {
        return match ($bucket) {
            'day' => $from->addDays($i),
            'week' => $from->addWeeks($i),
            'month' => $from->addMonths($i),
        };
    }

    private function bucketKey(CarbonImmutable $date, string $bucket): string
    {
        return $bucket === 'month' ? $date->format('Y-m') : $date->format('Y-m-d');
    }

    protected function percentChange(float|int $current, float|int $previous): ?float
    {
        return (float) $previous == 0.0 ? null : round(($current - $previous) / $previous * 100, 1);
    }
}
