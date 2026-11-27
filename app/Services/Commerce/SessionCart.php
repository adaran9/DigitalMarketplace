<?php

namespace App\Services\Commerce;

use App\Contracts\Commerce\CartInterface;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session-backed cart. Digital products are licences, so each product appears once.
 * Only IDs are stored; prices always come from the database.
 */
class SessionCart implements CartInterface
{
    private const KEY = 'cart.products';

    public function __construct(private readonly Session $session) {}

    public function add(Product $product): void
    {
        $ids = $this->ids();
        if (! in_array($product->id, $ids, true)) {
            $this->store([...$ids, $product->id]);
        }
    }

    public function remove(Product $product): void
    {
        $this->store(array_values(array_diff($this->ids(), [$product->id])));
    }

    public function has(Product $product): bool
    {
        return in_array($product->id, $this->ids(), true);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function products(): Collection
    {
        $ids = $this->ids();
        if ($ids === []) {
            return collect();
        }

        $products = Product::published()->with(['author:id,name', 'category:id,name'])->whereIn('id', $ids)->get();

        // Drop items unpublished/deleted since they were added.
        if ($products->count() !== count($ids)) {
            $this->store($products->pluck('id')->all());
        }

        return $products;
    }

    public function total(?Collection $products = null): float
    {
        return round(($products ?? $this->products())->sum(fn (Product $p) => $p->currentPrice()), 2);
    }

    /** @return list<int> */
    private function ids(): array
    {
        return array_map('intval', (array) $this->session->get(self::KEY, []));
    }

    private function store(array $ids): void
    {
        $this->session->put(self::KEY, $ids);
    }
}
