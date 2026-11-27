<?php

namespace App\DTOs;

use App\Enums\PayoutMethod;

/** Where a payout is sent. Account is normalised (upper-case, no spaces). */
final readonly class PayoutDetails
{
    public string $account;

    public function __construct(public PayoutMethod $method, string $account)
    {
        $this->account = strtoupper(str_replace(' ', '', trim($account)));
    }

    public static function fromArray(array $data, string $methodKey = 'payout_method', string $accountKey = 'payout_account'): self
    {
        return new self(PayoutMethod::from($data[$methodKey]), $data[$accountKey]);
    }

    public function toArray(): array
    {
        return ['method' => $this->method->value, 'account' => $this->account];
    }
}
