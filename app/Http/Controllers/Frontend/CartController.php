<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Commerce\CartInterface;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartInterface $cart) {}

    public function index(): View
    {
        $products = $this->cart->products();

        return view('frontend.cart.index', ['products' => $products, 'total' => $this->cart->total($products)]);
    }

    public function store(Product $product): RedirectResponse
    {
        abort_unless($product->isPublished(), 404);
        $this->cart->add($product);

        return back()->with('toast', '“'.$product->title.'” '.__('was added to your cart.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('toast', __('Item removed from your cart.'));
    }
}
