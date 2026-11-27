<?php

namespace App\Contracts\Payments;

use App\Models\WalletTransaction;
use Illuminate\Http\Request;

/** Wallet top-ups and author payouts. */
interface DepositGatewayInterface
{
    public function name(): string;

    public function startDeposit(WalletTransaction $transaction): string;

    public function confirmDeposit(WalletTransaction $transaction, Request $request): ?string;

    /** True when payouts complete instantly (test mode); otherwise an admin settles them. */
    public function supportsInstantPayouts(): bool;
}
