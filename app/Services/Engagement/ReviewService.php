<?php

namespace App\Services\Engagement;

use App\Contracts\Engagement\ReviewServiceInterface;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\BaseService;

/** Verified-buyer reviews; Review model events keep the product rating in sync. */
class ReviewService extends BaseService implements ReviewServiceInterface
{
    public function canReview(Product $product, ?User $user): bool
    {
        return $product->isPurchasedBy($user);
    }

    public function submit(Product $product, User $user, int $rating, ?string $comment): Review
    {
        return $product->reviews()->updateOrCreate(['user_id' => $user->id], ['rating' => $rating, 'comment' => $comment]);
    }

    public function forProductPage(Product $product, ?User $viewer): array
    {
        $reviews = $product->reviews()->with('user:id,name,avatar')->latest()->limit(20)->get();
        $canReview = $this->canReview($product, $viewer);

        return [
            'reviews' => $reviews,
            'breakdown' => $product->reviews()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating'),
            'canReview' => $canReview,
            'mine' => $canReview ? $product->reviews()->where('user_id', $viewer->id)->first() : null,
        ];
    }
}
