<?php

namespace App\Services\Finance;

use App\Contracts\Finance\WalletServiceInterface;
use App\DTOs\PayoutDetails;
use App\Enums\WalletTransactionStatus as Status;
use App\Enums\WalletTransactionType as Type;
use App\Exceptions\Business\AmountBelowMinimumException;
use App\Exceptions\Business\InsufficientFundsException;
use App\Models\Order;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\BaseService;
use Illuminate\Support\Str;

/**
 * Ledger-based wallet. users.balance is a cache of the ledger (see recalculate());
 * every balance change locks the user row so concurrent requests cannot overspend.
 */
class WalletService extends BaseService implements WalletServiceInterface
{
    public const MIN_DEPOSIT = 5;
    public const MAX_DEPOSIT = 5000;
    public const MIN_WITHDRAWAL = 10;

    public function startDeposit(User $user, float $amount, string $method): WalletTransaction
    {
        return $user->walletTransactions()->create([
            'type' => Type::Deposit->value,
            'amount' => round($amount, 2),
            'status' => Status::Pending->value,
            'method' => $method,
        ]);
    }

    public function completeDeposit(WalletTransaction $transaction, string $reference): void
    {
        $this->transaction(function () use ($transaction, $reference) {
            $tx = WalletTransaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            if (! $tx->isPending()) {
                return; // idempotent
            }
            $tx->update(['status' => Status::Completed->value, 'reference' => $reference, 'processed_at' => now()]);
            $this->recalculate($tx->user);
        });
    }

    public function failDeposit(WalletTransaction $transaction, bool $cancelledByUser = false): void
    {
        if ($transaction->isPending()) {
            $transaction->update([
                'status' => ($cancelledByUser ? Status::Cancelled : Status::Failed)->value,
                'processed_at' => now(),
            ]);
        }
    }

    public function requestWithdrawal(User $user, float $amount, PayoutDetails $payout, string $method, bool $instant): WalletTransaction
    {
        return $this->transaction(function () use ($user, $amount, $payout, $method, $instant) {
            $user = $this->lock($user);
            $amount = round($amount, 2);

            if ($amount < self::MIN_WITHDRAWAL) {
                throw new AmountBelowMinimumException(__('The minimum withdrawal is $:min.', ['min' => self::MIN_WITHDRAWAL]));
            }
            if ($amount > (float) $user->balance) {
                throw new InsufficientFundsException(__('You cannot withdraw more than your available balance.'));
            }

            $tx = $user->walletTransactions()->create([
                'type' => Type::Withdrawal->value,
                'amount' => -$amount,
                'status' => ($instant ? Status::Completed : Status::Pending)->value,
                'method' => $method,
                'reference' => $instant ? 'test_payout_'.Str::lower(Str::random(12)) : null,
                'meta' => $payout->toArray(),
                'processed_at' => $instant ? now() : null,
            ]);
            $this->recalculate($user);

            return $tx;
        });
    }

    public function settleWithdrawal(WalletTransaction $transaction, bool $approve, ?string $reference = null): void
    {
        $this->transaction(function () use ($transaction, $approve, $reference) {
            $tx = WalletTransaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            if (! $tx->isPending() || ! $tx->isWithdrawal()) {
                return;
            }
            $tx->update([
                'status' => ($approve ? Status::Completed : Status::Cancelled)->value, // cancelling releases the hold
                'reference' => $reference ?? $tx->reference,
                'processed_at' => now(),
            ]);
            $this->recalculate($tx->user);
        });
    }

    public function payOrder(User $user, Order $order): bool
    {
        return $this->transaction(function () use ($user, $order) {
            $user = $this->lock($user);
            if ((float) $user->balance < (float) $order->total) {
                return false;
            }
            $user->walletTransactions()->create([
                'type' => Type::Purchase->value,
                'amount' => -(float) $order->total,
                'status' => Status::Completed->value,
                'method' => 'wallet',
                'reference' => $order->number,
                'order_id' => $order->id,
                'processed_at' => now(),
            ]);
            $this->recalculate($user);

            return true;
        });
    }

    public function creditEarning(int $authorId, float $amount, Order $order, string $productTitle): void
    {
        WalletTransaction::create([
            'user_id' => $authorId,
            'type' => Type::Earning->value,
            'amount' => round($amount, 2),
            'status' => Status::Completed->value,
            'method' => 'system',
            'reference' => $order->number,
            'order_id' => $order->id,
            'meta' => ['product' => $productTitle],
            'processed_at' => now(),
        ]);
        $this->recalculate(User::find($authorId));
    }

    public function recalculate(?User $user): void
    {
        if (! $user) {
            return;
        }
        $balance = (float) $user->walletTransactions()->affectingBalance()->sum('amount');
        $user->forceFill(['balance' => round($balance, 2)])->saveQuietly();
    }

    private function lock(User $user): User
    {
        return User::whereKey($user->id)->lockForUpdate()->firstOrFail();
    }
}
