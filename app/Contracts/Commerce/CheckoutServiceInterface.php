<?php

namespace App\Contracts\Commerce;

use App\Contracts\Payments\PaymentGatewayInterface;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

interface CheckoutServiceInterface
{
    public function gateway(): PaymentGatewayInterface;

    public function createOrder(User $buyer, Collection $products): Order;

    /** Idempotent: credits authors, bumps stats and sends receipts once. */
    public function markPaid(Order $order, string $reference): void;

    public function markFailed(Order $order, OrderStatus $status = OrderStatus::Failed): void;

    /** Pays the order from the buyer's wallet. False when the balance is too low. */
    public function payWithWallet(User $buyer, Order $order): bool;

    /** Confirms a card payment on the gateway's return URL. */
    public function confirmGatewayPayment(Order $order, \Illuminate\Http\Request $request): void;
}
