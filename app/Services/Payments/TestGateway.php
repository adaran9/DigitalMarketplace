<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

/**
 * Simulated provider for local development: payments happen on internal pages
 * (TestGatewayController / TestDepositController). No money moves.
 */
class TestGateway extends AbstractPaymentGateway
{
    /** Mirrors Stripe's test card that is always declined. */
    public const DECLINED_CARD = '4000000000000002';

    public function name(): string
    {
        return 'test';
    }

    public function startPayment(Order $order): string
    {
        return route('checkout.test-gateway', $order);
    }

    public function confirmPayment(Order $order, Request $request): ?string
    {
        // The simulated page marks the order itself.
        return $order->isPaid() ? $order->payment_reference : null;
    }

    public function startDeposit(WalletTransaction $transaction): string
    {
        return route('wallet.test-gateway', $transaction);
    }

    public function confirmDeposit(WalletTransaction $transaction, Request $request): ?string
    {
        return $transaction->isCompleted() ? $transaction->reference : null;
    }

    public function supportsInstantPayouts(): bool
    {
        return true;
    }

    /** Outcome of the simulated card form. */
    public static function approves(string $outcome, ?string $cardNumber): bool
    {
        return $outcome === 'approve' && preg_replace('/\D/', '', (string) $cardNumber) !== self::DECLINED_CARD;
    }

    public static function reference(): string
    {
        return 'test_'.strtolower(\Illuminate\Support\Str::random(16));
    }
}
