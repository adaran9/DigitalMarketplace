<?php

namespace App\Models;

use App\Models\Concerns\HasSlugRouteKey;
use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory, HasSlugRouteKey, ResolvesAssetUrls;

    protected $fillable = ['admin_id', 'title', 'slug', 'tag', 'excerpt', 'body', 'thumbnail', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function thumbnailUrl(): string
    {
        return $this->assetUrl($this->thumbnail, 'assets/frontend/images/blog/'.strtolower($this->tag ?: 'design').'.svg');
    }

    /** Rough reading time in minutes (200 words/min). */
    public function readingTime(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
