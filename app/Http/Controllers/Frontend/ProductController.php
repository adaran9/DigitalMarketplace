<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Catalog\ProductCatalogInterface;
use App\Contracts\Engagement\ReviewServiceInterface;
use App\DTOs\ProductFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Catalog\ProductFilterRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductCatalogInterface $catalog) {}

    public function index(ProductFilterRequest $request): View|JsonResponse
    {
        $filters = $request->filters();
        $category = $this->catalog->findCategory($filters->category);

        $data = [
            'products' => $this->catalog->search($filters, $category),
            'category' => $category,
            'sidebarCategories' => $this->catalog->sidebarCategories(),
            'totalCount' => $this->catalog->totalPublished(),
            'sorts' => ProductFilters::SORTS,
            'filters' => $filters->toArray(),
            'pageTitle' => $category?->name ?? ($filters->search ? 'Results for "'.$filters->search.'"' : 'All Products'),
        ];

        // AJAX filtering (products-filter.js) only needs the fragments that change.
        if ($request->ajax()) {
            return response()->json([
                'title' => $data['pageTitle'],
                'results' => view('frontend.products.partials.results', $data)->render(),
                'categories' => view('frontend.products.partials.categories', $data)->render(),
            ])->header('Vary', 'X-Requested-With');
        }

        return view('frontend.products.index', $data);
    }

    public function show(Request $request, Product $product, ReviewServiceInterface $reviews): View
    {
        abort_unless($product->isPublished(), 404);

        $product->load(['author' => fn ($q) => $q->withCount(['products' => fn ($p) => $p->published()]), 'category.parent']);
        $reviewData = $reviews->forProductPage($product, $request->user());

        return view('frontend.products.show', [
            'product' => $product,
            'related' => $this->catalog->related($product),
            'reviews' => $reviewData['reviews'],
            'breakdown' => $reviewData['breakdown'],
            'canReview' => $reviewData['canReview'],
            'myReview' => $reviewData['mine'],
        ]);
    }
}
