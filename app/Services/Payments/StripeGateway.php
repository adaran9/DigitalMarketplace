<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use RuntimeException;
use Stripe\StripeClient;

/**
 * Stripe Checkout (hosted page). TEST keys only: card 4242 4242 4242 4242, any future date/CVC.
 * Real author payouts would need Stripe Connect, so payouts are settled by an admin.
 */
class StripeGateway extends AbstractPaymentGateway
{
    private StripeClient $stripe;

    public function __construct(string $secret)
    {
        if (! str_starts_with($secret, 'sk_test_')) {
            throw new RuntimeException('Only Stripe TEST secret keys (sk_test_...) are allowed in this project.');
        }

        $this->stripe = new StripeClient($secret);
    }

    public function name(): string
    {
        return 'stripe';
    }

    public function startPayment(Order $order): string
    {
        $order->loadMissing('items');

        $session = $this->createSession(
            lineItems: $order->items->map(fn ($item) => $this->lineItem($item->title, $item->price))->all(),
            metadata: ['order_number' => $order->number],
            email: $order->email,
            successUrl: route('checkout.success', $order),
            cancelUrl: route('checkout.cancel', $order),
        );
        $order->update(['payment_reference' => $session->id]);

        return $session->url;
    }

    public function confirmPayment(Order $order, Request $request): ?string
    {
        $session = $this->retrieveSession($request, $order->payment_reference);

        $valid = $session
            && ($session->metadata['order_number'] ?? null) === $order->number
            && $session->amount_total === $this->toCents($order->total)
            && $session->payment_status === 'paid';

        return $valid ? ($session->payment_intent ?? $session->id) : null;
    }

    public function startDeposit(WalletTransaction $transaction): string
    {
        $session = $this->createSession(
            lineItems: [$this->lineItem($this->appName().' wallet top-up', $transaction->amount)],
            metadata: ['wallet_transaction' => (string) $transaction->id],
            email: $transaction->user->email,
            successUrl: route('wallet.deposit.success', $transaction),
            cancelUrl: route('wallet.deposit.cancel', $transaction),
        );
        $transaction->update(['reference' => $session->id]);

        return $session->url;
    }

    public function confirmDeposit(WalletTransaction $transaction, Request $request): ?string
    {
        $session = $this->retrieveSession($request, $transaction->reference);

        $valid = $session
            && ($session->metadata['wallet_transaction'] ?? null) === (string) $transaction->id
            && $session->amount_total === $this->toCents($transaction->amount)
            && $session->payment_status === 'paid';

        return $valid ? ($session->payment_intent ?? $session->id) : null;
    }

    public function supportsInstantPayouts(): bool
    {
        return false;
    }

    private function lineItem(string $name, float|string $amount): array
    {
        return ['quantity' => 1, 'price_data' => ['currency' => $this->currency(), 'unit_amount' => $this->toCents($amount), 'product_data' => ['name' => $name]]];
    }

    private function createSession(array $lineItems, array $metadata, string $email, string $successUrl, string $cancelUrl): \Stripe\Checkout\Session
    {
        return $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $email,
            'metadata' => $metadata,
            'line_items' => $lineItems,
            'success_url' => $successUrl.'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $cancelUrl,
        ]);
    }

    /** Only the session we created for this record can confirm it. */
    private function retrieveSession(Request $request, ?string $expectedId): ?\Stripe\Checkout\Session
    {
        $sessionId = (string) $request->query('session_id');

        return $sessionId !== '' && $sessionId === $expectedId ? $this->stripe->checkout->sessions->retrieve($sessionId) : null;
    }
}
