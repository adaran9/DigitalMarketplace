<?php

namespace App\Services\Payments;

use App\Contracts\Payments\DepositGatewayInterface;
use App\Contracts\Payments\PaymentGatewayInterface;

/**
 * Base for every payment driver. Each driver both charges orders and handles wallet
 * top-ups/payouts; concrete classes only implement the provider specifics.
 */
abstract class AbstractPaymentGateway implements PaymentGatewayInterface, DepositGatewayInterface
{
    abstract public function name(): string;

    protected function currency(): string
    {
        return (string) config('payments.currency', 'usd');
    }

    /** Providers work in the smallest currency unit. */
    protected function toCents(float|string $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    protected function appName(): string
    {
        return (string) config('app.name');
    }
}
