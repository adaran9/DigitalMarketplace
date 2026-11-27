<?php

namespace App\Contracts\Finance;

/** Sales analytics for one scope (whole platform or a single author). */
interface SalesMetricsInterface
{
    /** KPI => ['value' => .., 'previous' => .., 'change' => ?float] */
    public function summary(string $period): array;

    /** Every bucket of the period (zeros included), oldest first. */
    public function series(string $period): array;

    public function topProducts(string $period, int $limit = 5): array;
}
