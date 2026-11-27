<?php

namespace App\Http\Requests\Finance;

use App\Services\Finance\WalletService;
use Illuminate\Foundation\Http\FormRequest;

class DepositRequest extends FormRequest
{
    public function rules(): array
    {
        return ['amount' => ['required', 'numeric', 'min:'.WalletService::MIN_DEPOSIT, 'max:'.WalletService::MAX_DEPOSIT]];
    }
}
