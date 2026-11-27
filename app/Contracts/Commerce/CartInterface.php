<?php

namespace App\Contracts\Commerce;

use App\Models\Product;
use Illuminate\Support\Collection;

interface CartInterface
{
    public function add(Product $product): void;

    public function remove(Product $product): void;

    public function has(Product $product): bool;

    public function clear(): void;

    public function count(): int;

    /** @return Collection<int, Product> published products currently in the cart */
    public function products(): Collection;

    public function total(?Collection $products = null): float;
}
