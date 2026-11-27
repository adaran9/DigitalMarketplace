<?php

namespace App\Contracts\Media;

use Illuminate\Http\UploadedFile;

interface ImageStorageInterface
{
    /** Stores the upload and returns the public relative path (e.g. "storage/products/x.jpg"). */
    public function store(UploadedFile $file, string $directory): string;

    /** Deletes a previously stored file; ignores bundled theme assets and external URLs. */
    public function delete(?string $path): void;
}
