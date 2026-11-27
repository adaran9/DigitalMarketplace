<?php

namespace App\Http\Controllers\Frontend\Author;

use App\Contracts\Authors\AuthorProductServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Author\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Seller CRUD for own products; ownership is enforced by ProductPolicy::manage. */
class ProductController extends Controller
{
    public function __construct(private readonly AuthorProductServiceInterface $products) {}

    public function index(Request $request): View
    {
        return view('frontend.dashboard.author.products.index', [
            'products' => $this->products->paginateFor($request->user(), $request->query('status')),
        ]);
    }

    public function create(): View
    {
        return view('frontend.dashboard.author.products.form', ['product' => new Product(), 'categories' => $this->products->categoryTree()]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->products->create($request->user(), $request->validated(), $request->file('thumbnail'));

        return redirect()->route('author.products.index')->with('toast', __('Product submitted. It will be visible after admin approval.'));
    }

    public function edit(Product $product): View
    {
        $this->authorizeOwner($product);

        return view('frontend.dashboard.author.products.form', ['product' => $product, 'categories' => $this->products->categoryTree()]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($product);
        $this->products->update($product, $request->validated(), $request->file('thumbnail'));

        return redirect()->route('author.products.index')->with('toast', __('Product updated and sent for review.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeOwner($product);
        $this->products->delete($product); // ProductAlreadySoldException → flash message

        return redirect()->route('author.products.index')->with('toast', __('Product deleted.'));
    }

    /** Someone else's product is reported as "not found", not "forbidden". */
    private function authorizeOwner(Product $product): void
    {
        abort_unless(request()->user()->can('manage', $product), 404);
    }
}
