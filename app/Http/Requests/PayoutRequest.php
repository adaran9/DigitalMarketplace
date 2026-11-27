<?php

namespace App\Http\Requests;

use App\DTOs\PayoutDetails;
use App\Enums\PayoutMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared validation for anything that sends money out (author withdrawals, platform payouts).
 * Subclasses choose field names and add their own amount rules.
 */
abstract class PayoutRequest extends FormRequest
{
    protected string $methodField = 'payout_method';

    protected string $accountField = 'payout_account';

    abstract protected function amountRules(): array;

    public function rules(): array
    {
        $method = PayoutMethod::tryFrom((string) $this->input($this->methodField)) ?? PayoutMethod::Bank;

        return [
            'amount' => $this->amountRules(),
            $this->methodField => ['required', Rule::enum(PayoutMethod::class)],
            $this->accountField => ['required', 'string', 'max:100', $method->accountRule()],
        ] + $this->extraRules();
    }

    protected function extraRules(): array
    {
        return [];
    }

    public function messages(): array
    {
        return [$this->accountField.'.regex' => __('Please enter a valid IBAN (e.g. RO49AAAA1B31007593840000).')];
    }

    public function payout(): PayoutDetails
    {
        return PayoutDetails::fromArray($this->validated(), $this->methodField, $this->accountField);
    }

    public function amount(): float
    {
        return (float) $this->validated('amount');
    }
}
