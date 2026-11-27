<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Commerce\CheckoutServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commerce\TestPaymentRequest;
use App\Models\Order;
use App\Services\Payments\TestGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Simulated card page for orders (PAYMENT_DRIVER=test). */
class TestGatewayController extends Controller
{
    public function show(Order $order): View|RedirectResponse
    {
        $this->authorize('payWithTestGateway', $order);

        return $order->isPending()
            ? view('frontend.checkout.test-gateway', ['order' => $order->load('items')])
            : redirect()->route('checkout.success', $order);
    }

    public function process(TestPaymentRequest $request, Order $order, CheckoutServiceInterface $checkout): RedirectResponse
    {
        $this->authorize('payWithTestGateway', $order);

        $request->approved()
            ? $checkout->markPaid($order, TestGateway::reference())
            : $checkout->markFailed($order);

        return redirect()->route('checkout.success', $order);
    }
}
