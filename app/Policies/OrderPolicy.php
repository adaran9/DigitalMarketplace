<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/** Other people's orders answer 404 (not 403) so their existence is not revealed. */
class OrderPolicy
{
    public function view(User $user, Order $order): Response
    {
        return $order->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }

    /** Simulated payment page (PAYMENT_DRIVER=test). */
    public function payWithTestGateway(User $user, Order $order): Response
    {
        return $order->user_id === $user->id && $order->payment_driver === 'test'
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
