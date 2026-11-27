<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\PayoutRequest;

/** Admin withdrawing platform commission. */
class PlatformWithdrawRequest extends PayoutRequest
{
    protected string $methodField = 'method';

    protected string $accountField = 'account';

    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    protected function amountRules(): array
    {
        return ['required', 'numeric', 'min:1'];
    }

    protected function extraRules(): array
    {
        return ['note' => ['nullable', 'string', 'max:255']];
    }
}
