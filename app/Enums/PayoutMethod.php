<?php

namespace App\Enums;

enum PayoutMethod: string
{
    use HasValues;

    case Bank = 'bank';
    case PayPal = 'paypal';

    /** Validation rule for the payout account of this method. */
    public function accountRule(): string
    {
        return match ($this) {
            self::PayPal => 'email',
            self::Bank => 'regex:/^[A-Z]{2}\d{2}[A-Z0-9 ]{10,30}$/i', // IBAN
        };
    }

    public function displayName(): string
    {
        return $this === self::PayPal ? 'PayPal' : 'IBAN';
    }
}
