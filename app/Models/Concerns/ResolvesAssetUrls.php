<?php

namespace App\Models\Concerns;

/** Turns stored image paths (storage path, bundled asset or absolute URL) into public URLs. */
trait ResolvesAssetUrls
{
    protected function assetUrl(?string $path, string $fallback): string
    {
        if (! $path) {
            return asset($fallback);
        }

        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://') ? $path : asset($path);
    }
}
