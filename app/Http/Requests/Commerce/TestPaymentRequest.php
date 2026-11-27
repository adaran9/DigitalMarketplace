<?php

namespace App\Http\Requests\Commerce;

use App\Services\Payments\TestGateway;
use Illuminate\Foundation\Http\FormRequest;

/** Simulated card form (orders and wallet top-ups). */
class TestPaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'outcome' => ['required', 'in:approve,decline'],
            'card_number' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function approved(): bool
    {
        return TestGateway::approves($this->validated('outcome'), $this->validated('card_number'));
    }
}
