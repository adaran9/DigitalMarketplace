<?php

namespace App\Contracts\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/** Takes payment for an order (card checkout). */
interface PaymentGatewayInterface
{
    /** Short identifier stored on orders/transactions ("test", "stripe"). */
    public function name(): string;

    /** Start the payment; returns the URL the customer must be sent to. */
    public function startPayment(Order $order): string;

    /** Payment reference when the order is confirmed as paid, otherwise null. */
    public function confirmPayment(Order $order, Request $request): ?string;
}
