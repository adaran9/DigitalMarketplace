<?php

namespace App\Contracts\Authors;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

/** Seller-side product management. Every create/update goes back to admin review. */
interface AuthorProductServiceInterface
{
    public function paginateFor(User $author, ?string $status = null): LengthAwarePaginator;

    public function create(User $author, array $data, UploadedFile $thumbnail): Product;

    public function update(Product $product, array $data, ?UploadedFile $thumbnail = null): Product;

    /** @throws \App\Exceptions\Business\ProductAlreadySoldException */
    public function delete(Product $product): void;

    public function categoryTree(): Collection;
}
