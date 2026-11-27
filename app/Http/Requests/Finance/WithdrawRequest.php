<?php

namespace App\Http\Requests\Finance;

use App\Http\Requests\PayoutRequest;
use App\Services\Finance\WalletService;

/** Author withdrawal from the wallet. */
class WithdrawRequest extends PayoutRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAuthor();
    }

    protected function amountRules(): array
    {
        return ['required', 'numeric', 'min:'.WalletService::MIN_WITHDRAWAL];
    }
}
