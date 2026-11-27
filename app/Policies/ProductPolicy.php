<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /** Public product page: only approved products. */
    public function view(?User $user, Product $product): bool
    {
        return $product->isPublished();
    }

    /** Authors manage only their own products. */
    public function manage(User $user, Product $product): bool
    {
        return $user->isAuthor() && $product->user_id === $user->id;
    }

    public function review(User $user, Product $product): bool
    {
        return $product->isPurchasedBy($user);
    }
}
