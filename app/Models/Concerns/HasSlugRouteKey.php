<?php

namespace App\Models\Concerns;

/** Route-model binding by the "slug" column. */
trait HasSlugRouteKey
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
