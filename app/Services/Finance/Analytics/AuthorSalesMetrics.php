<?php

namespace App\Services\Finance\Analytics;

use Illuminate\Database\Query\Builder;

/** One author's sales; "net" is what the author earned. */
class AuthorSalesMetrics extends AbstractSalesMetrics
{
    public function __construct(private readonly int $authorId) {}

    protected function netExpression(): string
    {
        return 'order_items.author_earning';
    }

    protected function applyScope(Builder $query): void
    {
        $query->where('order_items.author_id', $this->authorId);
    }
}
