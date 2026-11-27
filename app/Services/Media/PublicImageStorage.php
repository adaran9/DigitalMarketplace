<?php

namespace App\Services\Media;

use App\Contracts\Media\ImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Uploads on the "public" disk, referenced as "storage/<dir>/<file>" (served via the storage symlink). */
class PublicImageStorage implements ImageStorageInterface
{
    private const PREFIX = 'storage/';

    public function store(UploadedFile $file, string $directory): string
    {
        return self::PREFIX.$file->store($directory, 'public');
    }

    public function delete(?string $path): void
    {
        if ($path && str_starts_with($path, self::PREFIX)) {
            Storage::disk('public')->delete(substr($path, strlen(self::PREFIX)));
        }
    }
}
