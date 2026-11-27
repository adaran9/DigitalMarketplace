<?php

namespace App\Contracts\Catalog;

use App\DTOs\ProductFilters;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/** Read side of the public catalog. */
interface ProductCatalogInterface
{
    public function search(ProductFilters $filters, ?Category $category, int $perPage = 12): LengthAwarePaginator;

    public function findCategory(?string $slug): ?Category;

    public function sidebarCategories(): Collection;

    public function totalPublished(): int;

    public function related(Product $product, int $limit = 4): Collection;

    /** Data for the home page sections. */
    public function homeSections(): array;
}
