<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_PENDING = OrderStatus::Pending->value;
    public const STATUS_PAID = OrderStatus::Paid->value;
    public const STATUS_FAILED = OrderStatus::Failed->value;
    public const STATUS_CANCELLED = OrderStatus::Cancelled->value;

    protected $fillable = [
        'number', 'user_id', 'email', 'name', 'status', 'subtotal', 'total', 'currency',
        'payment_driver', 'payment_reference', 'paid_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->number ??= 'DM-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }
}
