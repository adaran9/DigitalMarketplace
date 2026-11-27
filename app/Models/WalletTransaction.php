<?php

namespace App\Models;

use App\Enums\WalletTransactionStatus as Status;
use App\Enums\WalletTransactionType as Type;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    public const DEPOSIT = Type::Deposit->value;
    public const WITHDRAWAL = Type::Withdrawal->value;
    public const EARNING = Type::Earning->value;
    public const PURCHASE = Type::Purchase->value;
    public const REFUND = Type::Refund->value;

    public const PENDING = Status::Pending->value;
    public const COMPLETED = Status::Completed->value;
    public const FAILED = Status::Failed->value;
    public const CANCELLED = Status::Cancelled->value;

    protected $fillable = ['user_id', 'type', 'amount', 'status', 'method', 'reference', 'meta', 'order_id', 'processed_at'];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
        'processed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Rows that affect the balance: everything completed, plus pending withdrawals
     * (money is held as soon as a payout is requested).
     */
    public function scopeAffectingBalance(Builder $q): void
    {
        $q->where(fn ($w) => $w->where('status', self::COMPLETED)
            ->orWhere(fn ($x) => $x->where('type', self::WITHDRAWAL)->where('status', self::PENDING)));
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::COMPLETED;
    }

    public function isDeposit(): bool
    {
        return $this->type === self::DEPOSIT;
    }

    public function isWithdrawal(): bool
    {
        return $this->type === self::WITHDRAWAL;
    }

    public function isCredit(): bool
    {
        return (float) $this->amount > 0;
    }
}
