<?php

namespace App\Services\Catalog;

use App\Contracts\Catalog\ProductCatalogInterface;
use App\DTOs\ProductFilters;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductCatalogService implements ProductCatalogInterface
{
    private const CARD_RELATIONS = ['author:id,name'];

    public function search(ProductFilters $filters, ?Category $category, int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::published()->with(self::CARD_RELATIONS);

        $this->applySearch($query, $filters->search);
        if ($category) {
            $query->whereIn('category_id', $category->selfAndChildrenIds());
        }
        if ($filters->minRating) {
            $query->where('rating', '>=', $filters->minRating);
        }
        if ($filters->minPrice !== null) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$filters->minPrice]);
        }
        if ($filters->maxPrice !== null) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$filters->maxPrice]);
        }
        $this->applySort($query, $filters->sort);

        return $query->paginate($perPage)->withQueryString();
    }

    public function findCategory(?string $slug): ?Category
    {
        return $slug ? Category::active()->where('slug', $slug)->first() : null;
    }

    public function sidebarCategories(): Collection
    {
        $published = fn ($q) => $q->published();

        return Category::active()->roots()
            ->with(['children' => fn ($q) => $q->active()->withCount(['products' => $published])])
            ->withCount(['products' => $published])
            ->orderBy('sort_order')
            ->get();
    }

    public function totalPublished(): int
    {
        return Product::published()->count();
    }

    public function related(Product $product, int $limit = 4): Collection
    {
        return Product::published()->with(self::CARD_RELATIONS)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inRandomOrder()->limit($limit)->get();
    }

    public function homeSections(): array
    {
        $popularCategories = Category::active()->whereNotNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->published()])
            ->orderByDesc('products_count')->limit(8)->get();

        $latest = fn () => Product::published()->with(self::CARD_RELATIONS)->latest();

        $tabs = collect([['key' => 'all', 'label' => 'All Items', 'products' => $latest()->limit(8)->get()]])
            ->merge($popularCategories->take(6)->map(fn (Category $c) => [
                'key' => $c->slug,
                'label' => $c->name,
                'products' => $latest()->where('category_id', $c->id)->limit(8)->get(),
            ]));

        $topAuthor = User::where('user_type', 'author')
            ->whereHas('products', fn ($q) => $q->published())
            ->orderByDesc('total_sales')->first();

        return [
            'popularCategories' => $popularCategories,
            'tabs' => $tabs,
            // Most recently featured first, so a product just featured by an admin shows up immediately.
            'featured' => Product::published()->where('is_featured', true)->with(self::CARD_RELATIONS)->latest('featured_at')->limit(4)->get(),
            'bestSelling' => Product::published()->with(self::CARD_RELATIONS)->orderByDesc('sales_count')->limit(6)->get(),
            'topAuthor' => $topAuthor,
            'topAuthorProducts' => $topAuthor
                ? $topAuthor->products()->published()->orderByDesc('sales_count')->limit(4)->get()
                : collect(),
        ];
    }

    private function applySearch(Builder $query, ?string $term): void
    {
        if (! $term) {
            return;
        }
        $query->where(fn ($q) => $q
            ->where('title', 'like', "%{$term}%")
            ->orWhere('short_description', 'like', "%{$term}%")
            ->orWhereJsonContains('tags', strtolower($term))
            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$term}%")));
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'best-selling' => $query->orderByDesc('sales_count'),
            'best-rating' => $query->orderByDesc('rating')->orderByDesc('rating_count'),
            'price-low' => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'price-high' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            default => $query->latest(),
        };
    }
}
