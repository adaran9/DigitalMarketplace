<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettleWithdrawalRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,reject'],
            'reference' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function approved(): bool
    {
        return $this->validated('decision') === 'approve';
    }
}
