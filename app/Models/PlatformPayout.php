<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformPayout extends Model
{
    protected $fillable = ['admin_id', 'amount', 'method', 'account', 'status', 'reference', 'note'];

    protected $casts = ['amount' => 'decimal:2'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
