<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Finance\WalletServiceInterface;
use App\Enums\WalletTransactionStatus;
use App\Enums\WalletTransactionType;
use App\Http\Requests\Admin\SettleWithdrawalRequest;
use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WithdrawalController extends AdminController
{
    public function index(): View
    {
        $status = $this->statusFilter('pending');
        $withdrawals = WalletTransaction::where('type', WalletTransactionType::Withdrawal->value);

        return view('admin.withdrawals.index', [
            'withdrawals' => (clone $withdrawals)->with('user:id,name,email,balance')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'pendingTotal' => (float) -(clone $withdrawals)->where('status', WalletTransactionStatus::Pending->value)->sum('amount'),
        ]);
    }

    public function settle(SettleWithdrawalRequest $request, WalletTransaction $transaction, WalletServiceInterface $wallet): RedirectResponse
    {
        abort_unless($transaction->isWithdrawal(), 404);
        $approve = $request->approved();
        $wallet->settleWithdrawal($transaction, $approve, $request->validated('reference'));

        return $this->backWithSuccess($approve
            ? __('Payout marked as paid.')
            : __('Payout rejected and the amount returned to the author\'s balance.'));
    }
}
