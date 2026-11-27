<?php

namespace App\Enums;

enum WalletTransactionType: string
{
    use HasValues;

    case Deposit = 'deposit';
    case Withdrawal = 'withdrawal';
    case Earning = 'earning';
    case Purchase = 'purchase';
    case Refund = 'refund';

    /** Credits increase the balance, debits decrease it. */
    public function isCredit(): bool
    {
        return in_array($this, [self::Deposit, self::Earning, self::Refund], true);
    }
}
