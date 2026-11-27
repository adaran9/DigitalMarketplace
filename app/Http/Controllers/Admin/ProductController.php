<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Requests\Admin\UpdateProductStatusRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Moderation of author products. */
class ProductController extends AdminController
{
    public function index(Request $request): View
    {
        return view('admin.products.index', [
            'products' => Product::with(['author:id,name', 'category:id,name'])
                ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
                ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
                ->latest()->paginate(15)->withQueryString(),
            'counts' => Product::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function updateStatus(UpdateProductStatusRequest $request, Product $product): RedirectResponse
    {
        $status = $request->validated('status');
        $product->update(['status' => $status]);

        return $this->backWithSuccess(__('Product ":title" is now :status.', ['title' => $product->title, 'status' => __($status)]));
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $featured = ! $product->is_featured;
        $product->update(['is_featured' => $featured, 'featured_at' => $featured ? now() : null]);

        return $this->backWithSuccess($product->is_featured ? __('Product featured on the home page.') : __('Product removed from featured.'));
    }

    /** Sold products are unpublished instead of deleted (buyers keep access). */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->hasBeenSold()) {
            $product->update(['status' => ProductStatus::Rejected->value]);

            return $this->backWithSuccess(__('Product has sales, so it was unpublished instead of deleted.'));
        }

        $product->delete();

        return $this->backWithSuccess(__('Product deleted.'));
    }
}
