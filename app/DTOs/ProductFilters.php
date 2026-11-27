<?php

namespace App\DTOs;

/** Validated catalog filters (see ProductFilterRequest). */
final readonly class ProductFilters
{
    public const SORTS = [
        'latest' => 'Newest',
        'best-selling' => 'Best Selling',
        'best-rating' => 'Best Rating',
        'price-low' => 'Price: Low to High',
        'price-high' => 'Price: High to Low',
    ];

    public function __construct(
        public ?string $search = null,
        public ?string $category = null,
        public string $sort = 'latest',
        public ?int $minRating = null,
        public ?float $minPrice = null,
        public ?float $maxPrice = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            search: $data['q'] ?? null,
            category: $data['category'] ?? null,
            sort: $data['sort'] ?? 'latest',
            minRating: isset($data['rating']) ? (int) $data['rating'] : null,
            minPrice: isset($data['min_price']) ? (float) $data['min_price'] : null,
            maxPrice: isset($data['max_price']) ? (float) $data['max_price'] : null,
        );
    }

    /** Shape used by the Blade views (query-string names). */
    public function toArray(): array
    {
        return array_filter([
            'q' => $this->search, 'category' => $this->category, 'sort' => $this->sort === 'latest' ? null : $this->sort,
            'rating' => $this->minRating, 'min_price' => $this->minPrice, 'max_price' => $this->maxPrice,
        ], fn ($v) => $v !== null);
    }
}
