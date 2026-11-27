<?php

namespace App\Contracts\Finance;

use App\DTOs\PayoutDetails;
use App\Models\PlatformPayout;

interface PlatformRevenueInterface
{
    /** @return array{gross: float, author_earnings: float, commission: float, withdrawn: float, available: float, user_balances: float, pending_payouts: float} */
    public function summary(): array;

    public function withdraw(int $adminId, float $amount, PayoutDetails $payout, ?string $note = null): PlatformPayout;
}
