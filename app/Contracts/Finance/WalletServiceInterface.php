<?php

namespace App\Contracts\Finance;

use App\DTOs\PayoutDetails;
use App\Models\Order;
use App\Models\User;
use App\Models\WalletTransaction;

interface WalletServiceInterface
{
    public function startDeposit(User $user, float $amount, string $method): WalletTransaction;

    public function completeDeposit(WalletTransaction $transaction, string $reference): void;

    public function failDeposit(WalletTransaction $transaction, bool $cancelledByUser = false): void;

    /** Holds the amount immediately; $instant completes it right away (test mode). */
    public function requestWithdrawal(User $user, float $amount, PayoutDetails $payout, string $method, bool $instant): WalletTransaction;

    public function settleWithdrawal(WalletTransaction $transaction, bool $approve, ?string $reference = null): void;

    public function payOrder(User $user, Order $order): bool;

    public function creditEarning(int $authorId, float $amount, Order $order, string $productTitle): void;

    /** Re-derive users.balance from the transaction ledger. */
    public function recalculate(?User $user): void;
}
