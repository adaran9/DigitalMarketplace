<?php

namespace App\Services\Commerce;

use App\Contracts\Commerce\CheckoutServiceInterface;
use App\Contracts\Finance\WalletServiceInterface;
use App\Contracts\Payments\PaymentGatewayInterface;
use App\Enums\OrderStatus;
use App\Mail\NewOrderNotification;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CheckoutService extends BaseService implements CheckoutServiceInterface
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly WalletServiceInterface $wallet,
    ) {}

    public function gateway(): PaymentGatewayInterface
    {
        return $this->gateway;
    }

    public function createOrder(User $buyer, Collection $products): Order
    {
        return $this->transaction(function () use ($buyer, $products) {
            $total = round($products->sum(fn (Product $p) => $p->currentPrice()), 2);

            $order = Order::create([
                'user_id' => $buyer->id,
                'email' => $buyer->email,
                'name' => $buyer->name,
                'status' => OrderStatus::Pending->value,
                'subtotal' => $total,
                'total' => $total,
                'currency' => config('payments.currency'),
                'payment_driver' => $this->gateway->name(),
            ]);

            $order->items()->createMany($products->map(fn (Product $p) => [
                'product_id' => $p->id,
                'author_id' => $p->user_id,
                'title' => $p->title,
                'price' => $p->currentPrice(),
                'author_earning' => round($p->currentPrice() * $this->authorShare(), 2),
            ])->all());

            return $order;
        });
    }

    public function markPaid(Order $order, string $reference): void
    {
        $justPaid = $this->transaction(function () use ($order, $reference) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($order->isPaid()) {
                return false;
            }

            $order->update(['status' => OrderStatus::Paid->value, 'payment_reference' => $reference, 'paid_at' => now()]);

            foreach ($order->items as $item) {
                Product::whereKey($item->product_id)->increment('sales_count');
                User::whereKey($item->author_id)->increment('total_sales');
                $this->wallet->creditEarning($item->author_id, (float) $item->author_earning, $order, $item->title);
            }

            return true;
        });

        if ($justPaid) {
            $order = $order->fresh('items');
            $this->sendMailSafely([$order->email], new OrderConfirmation($order), ['order' => $order->number]);
            $this->sendMailSafely($this->adminAddress(), new NewOrderNotification($order), ['order' => $order->number]);
        }
    }

    public function markFailed(Order $order, OrderStatus $status = OrderStatus::Failed): void
    {
        if ($order->isPending()) {
            $order->update(['status' => $status->value]);
        }
    }

    public function payWithWallet(User $buyer, Order $order): bool
    {
        if (! $this->wallet->payOrder($buyer, $order)) {
            $this->markFailed($order, OrderStatus::Cancelled);

            return false;
        }

        $order->update(['payment_driver' => 'wallet']);
        $this->markPaid($order, 'wallet_'.$order->number);

        return true;
    }

    public function confirmGatewayPayment(Order $order, Request $request): void
    {
        if ($order->isPending() && $order->payment_driver === $this->gateway->name()
            && ($reference = $this->gateway->confirmPayment($order, $request))) {
            $this->markPaid($order, $reference);
        }
    }

    private function authorShare(): float
    {
        return (float) config('payments.author_share');
    }
}
