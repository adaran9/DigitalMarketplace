<?php

namespace App\Models;

use App\Enums\AuthorApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuthorApplication extends Model
{
    public const STATUS_PENDING = AuthorApplicationStatus::Pending->value;
    public const STATUS_APPROVED = AuthorApplicationStatus::Approved->value;
    public const STATUS_REJECTED = AuthorApplicationStatus::Rejected->value;

    protected $fillable = ['user_id', 'status', 'portfolio_url', 'specialty', 'about', 'admin_note', 'reviewed_by', 'reviewed_at'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
