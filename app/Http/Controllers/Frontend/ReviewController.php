<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Engagement\ReviewServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Engagement\StoreReviewRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /** Authorization (verified buyer) happens in StoreReviewRequest. */
    public function store(StoreReviewRequest $request, Product $product, ReviewServiceInterface $reviews): RedirectResponse
    {
        $reviews->submit($product, $request->user(), (int) $request->validated('rating'), $request->validated('comment'));

        return redirect()->to(route('products.show', $product).'#reviews')->with('toast', __('Thanks for your review!'));
    }
}
