<?php

namespace App\Services\Finance;

use App\Contracts\Finance\PlatformRevenueInterface;
use App\DTOs\PayoutDetails;
use App\Enums\OrderStatus;
use App\Enums\WalletTransactionStatus;
use App\Enums\WalletTransactionType;
use App\Exceptions\Business\InsufficientFundsException;
use App\Models\OrderItem;
use App\Models\PlatformPayout;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 *   commission = sale price − author earning
 *   available  = commission − platform payouts
 * User wallet balances are a liability, not revenue (reported separately).
 */
class PlatformRevenueService extends BaseService implements PlatformRevenueInterface
{
    public function summary(): array
    {
        $paid = OrderItem::whereHas('order', fn ($q) => $q->where('status', OrderStatus::Paid->value));
        $gross = (float) (clone $paid)->sum('price');
        $authors = (float) (clone $paid)->sum('author_earning');
        $commission = round($gross - $authors, 2);
        $withdrawn = (float) PlatformPayout::where('status', 'completed')->sum('amount');

        return [
            'gross' => $gross,
            'author_earnings' => $authors,
            'commission' => $commission,
            'withdrawn' => $withdrawn,
            'available' => round($commission - $withdrawn, 2),
            'user_balances' => (float) User::sum('balance'),
            'pending_payouts' => (float) -WalletTransaction::where('type', WalletTransactionType::Withdrawal->value)
                ->where('status', WalletTransactionStatus::Pending->value)->sum('amount'),
        ];
    }

    public function withdraw(int $adminId, float $amount, PayoutDetails $payout, ?string $note = null): PlatformPayout
    {
        return $this->transaction(function () use ($adminId, $amount, $payout, $note) {
            DB::table('platform_payouts')->lockForUpdate()->count(); // serialise concurrent withdrawals
            if ($amount > $this->summary()['available']) {
                throw new InsufficientFundsException(__('Amount exceeds the available platform revenue.'));
            }

            return PlatformPayout::create([
                'admin_id' => $adminId,
                'amount' => round($amount, 2),
                'method' => $payout->method->value,
                'account' => $payout->account,
                'status' => 'completed', // test mode: instant
                'reference' => 'test_platform_'.Str::lower(Str::random(10)),
                'note' => $note,
            ]);
        });
    }
}
