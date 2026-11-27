<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\Concerns\HasSlugRouteKey;
use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, HasSlugRouteKey, ResolvesAssetUrls;

    public const STATUS_PENDING = ProductStatus::Pending->value;
    public const STATUS_APPROVED = ProductStatus::Approved->value;
    public const STATUS_REJECTED = ProductStatus::Rejected->value;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'short_description', 'description',
        'features', 'tags', 'price', 'sale_price', 'thumbnail', 'preview_url', 'file_type',
        'file_size', 'sales_count', 'rating', 'rating_count', 'is_featured', 'featured_at', 'status',
    ];

    protected $casts = [
        'features' => 'array',
        'tags' => 'array',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'rating' => 'float',
        'is_featured' => 'boolean',
        'featured_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_APPROVED);
    }

    /** Price the customer pays. */
    public function currentPrice(): float
    {
        return (float) ($this->sale_price ?? $this->price);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Recompute sales_count / rating / rating_count from real data
     * (paid order items and reviews). Stored on the row for fast listing/sorting.
     */
    public function refreshStats(): void
    {
        $this->forceFill([
            'sales_count' => $this->orderItems()->whereHas('order', fn ($q) => $q->where('status', OrderStatus::Paid->value))->count(),
            'rating' => round((float) $this->reviews()->avg('rating'), 1),
            'rating_count' => $this->reviews()->count(),
        ])->saveQuietly();
    }

    /** Has this user bought this product (paid order)? */
    public function isPurchasedBy(?User $user): bool
    {
        return $user !== null && $this->orderItems()
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', OrderStatus::Paid->value))
            ->exists();
    }

    public function hasBeenSold(): bool
    {
        return $this->orderItems()->exists();
    }

    public function hasDiscount(): bool
    {
        return $this->sale_price !== null && (float) $this->sale_price < (float) $this->price;
    }

    /** Thumbnail URL — supports absolute URLs, storage paths and bundled theme images. */
    public function thumbnailUrl(): string
    {
        return $this->assetUrl($this->thumbnail, 'assets/frontend/images/thumbs/product-details.png');
    }
}
