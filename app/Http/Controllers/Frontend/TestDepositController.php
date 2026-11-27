<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Finance\WalletServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commerce\TestPaymentRequest;
use App\Models\WalletTransaction;
use App\Services\Payments\TestGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Simulated top-up page (PAYMENT_DRIVER=test). */
class TestDepositController extends Controller
{
    public function show(WalletTransaction $transaction): View|RedirectResponse
    {
        $this->authorize('payWithTestGateway', $transaction);

        return $transaction->isPending()
            ? view('frontend.dashboard.wallet-test-gateway', ['tx' => $transaction])
            : redirect()->route('wallet.index');
    }

    public function process(TestPaymentRequest $request, WalletTransaction $transaction, WalletServiceInterface $wallet): RedirectResponse
    {
        $this->authorize('payWithTestGateway', $transaction);

        if (! $request->approved()) {
            $wallet->failDeposit($transaction);

            return redirect()->route('wallet.index')->with('toast', __('Payment declined. No money was added.'));
        }

        $wallet->completeDeposit($transaction, TestGateway::reference());

        return redirect()->route('wallet.deposit.success', $transaction);
    }
}
