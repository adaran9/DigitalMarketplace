<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Commerce\CartInterface;
use App\Contracts\Commerce\CheckoutServiceInterface;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartInterface $cart,
        private readonly CheckoutServiceInterface $checkout,
    ) {}

    public function show(): View|RedirectResponse
    {
        $products = $this->cart->products();
        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->with('toast', __('Your cart is empty.'));
        }

        return view('frontend.checkout.show', [
            'products' => $products,
            'total' => $this->cart->total($products),
            'gateway' => $this->checkout->gateway()->name(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $products = $this->cart->products();
        if ($products->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $order = $this->checkout->createOrder($request->user(), $products);

        if ($request->input('pay_with') === 'wallet') {
            return $this->checkout->payWithWallet($request->user(), $order)
                ? redirect()->route('checkout.success', $order)
                : redirect()->route('checkout.show')->with('toast', __('Not enough balance in your wallet.'));
        }

        // Plain POST (not swapped by app-nav.js) so external gateway pages can load.
        return redirect()->away($this->checkout->gateway()->startPayment($order));
    }

    public function success(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $this->checkout->confirmGatewayPayment($order, $request);
        $order->refresh();

        if ($order->isPaid()) {
            $this->cart->clear();
        }

        return view('frontend.checkout.result', ['order' => $order->load('items.product')]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('view', $order);
        $this->checkout->markFailed($order, OrderStatus::Cancelled);

        return redirect()->route('cart.index')->with('toast', __('Payment was cancelled. Your cart is still here.'));
    }
}
