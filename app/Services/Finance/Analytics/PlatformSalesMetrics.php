<?php

namespace App\Services\Finance\Analytics;

use Illuminate\Database\Query\Builder;

/** All sales; "net" is the platform commission. */
class PlatformSalesMetrics extends AbstractSalesMetrics
{
    protected function netExpression(): string
    {
        return '(order_items.price - order_items.author_earning)';
    }

    protected function applyScope(Builder $query): void
    {
        // whole platform: no restriction
    }
}
