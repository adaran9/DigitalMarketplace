<?php

namespace App\Contracts\Engagement;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;

interface ReviewServiceInterface
{
    public function canReview(Product $product, ?User $user): bool;

    public function submit(Product $product, User $user, int $rating, ?string $comment): Review;

    /** @return array{reviews: \Illuminate\Support\Collection, breakdown: \Illuminate\Support\Collection, mine: ?Review, canReview: bool} */
    public function forProductPage(Product $product, ?User $viewer): array;
}
