<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Auth\Access\Response;

/** Other people's transactions answer 404 (not 403). */
class WalletTransactionPolicy
{
    public function manageDeposit(User $user, WalletTransaction $transaction): Response
    {
        return $this->ownsDeposit($user, $transaction) ? Response::allow() : Response::denyAsNotFound();
    }

    public function payWithTestGateway(User $user, WalletTransaction $transaction): Response
    {
        return $this->ownsDeposit($user, $transaction) && $transaction->method === 'test'
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    private function ownsDeposit(User $user, WalletTransaction $transaction): bool
    {
        return $transaction->user_id === $user->id && $transaction->isDeposit();
    }
}
