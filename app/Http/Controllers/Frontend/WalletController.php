<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Finance\WalletServiceInterface;
use App\Contracts\Payments\DepositGatewayInterface;
use App\Enums\WalletTransactionStatus;
use App\Enums\WalletTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\DepositRequest;
use App\Http\Requests\Finance\WithdrawRequest;
use App\Models\WalletTransaction;
use App\Services\Finance\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(
        private readonly WalletServiceInterface $wallet,
        private readonly DepositGatewayInterface $gateway,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('frontend.dashboard.wallet', [
            'user' => $user,
            'transactions' => $user->walletTransactions()
                ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
                ->latest()->paginate(15)->withQueryString(),
            'pendingPayouts' => (float) -$user->walletTransactions()
                ->where('type', WalletTransactionType::Withdrawal->value)
                ->where('status', WalletTransactionStatus::Pending->value)->sum('amount'),
            'gateway' => $this->gateway->name(),
            'instantPayouts' => $this->gateway->supportsInstantPayouts(),
            'limits' => ['minDeposit' => WalletService::MIN_DEPOSIT, 'maxDeposit' => WalletService::MAX_DEPOSIT, 'minWithdrawal' => WalletService::MIN_WITHDRAWAL],
        ]);
    }

    public function deposit(DepositRequest $request): RedirectResponse
    {
        $tx = $this->wallet->startDeposit($request->user(), (float) $request->validated('amount'), $this->gateway->name());

        return redirect()->away($this->gateway->startDeposit($tx));
    }

    public function depositSuccess(Request $request, WalletTransaction $transaction): RedirectResponse
    {
        $this->authorize('manageDeposit', $transaction);

        if ($transaction->isPending() && ($reference = $this->gateway->confirmDeposit($transaction, $request))) {
            $this->wallet->completeDeposit($transaction, $reference);
        }
        $transaction->refresh();

        return redirect()->route('wallet.index')->with('toast', $transaction->isCompleted()
            ? __(':amount was added to your wallet.', ['amount' => '$'.number_format($transaction->amount, 2)])
            : __('Top-up not completed.'));
    }

    public function depositCancel(WalletTransaction $transaction): RedirectResponse
    {
        $this->authorize('manageDeposit', $transaction);
        $this->wallet->failDeposit($transaction, cancelledByUser: true);

        return redirect()->route('wallet.index')->with('toast', __('Top-up cancelled.'));
    }

    public function withdraw(WithdrawRequest $request): RedirectResponse
    {
        $tx = $this->wallet->requestWithdrawal(
            $request->user(), $request->amount(), $request->payout(), $this->gateway->name(), $this->gateway->supportsInstantPayouts(),
        );
        $amount = '$'.number_format(-$tx->amount, 2);

        return redirect()->route('wallet.index')->with('toast', $tx->isCompleted()
            ? __('Withdrawal of :amount completed (test mode).', ['amount' => $amount])
            : __('Withdrawal of :amount requested. It will be processed by our team.', ['amount' => $amount]));
    }
}
