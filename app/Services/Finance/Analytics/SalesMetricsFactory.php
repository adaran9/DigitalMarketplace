<?php

namespace App\Services\Finance\Analytics;

use App\Contracts\Finance\SalesMetricsInterface;
use App\Models\User;

class SalesMetricsFactory
{
    public function forPlatform(): SalesMetricsInterface
    {
        return new PlatformSalesMetrics();
    }

    public function forAuthor(User $author): SalesMetricsInterface
    {
        return new AuthorSalesMetrics($author->id);
    }

    /** View data for the analytics partials. */
    public function report(SalesMetricsInterface $metrics, ?string $period): array
    {
        $period = AbstractSalesMetrics::normalizePeriod($period);

        return [
            'period' => $period,
            'kpis' => $metrics->summary($period),
            'points' => $metrics->series($period),
            'top' => $metrics->topProducts($period),
        ];
    }
}
