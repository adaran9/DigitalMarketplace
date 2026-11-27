<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserType;
use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, ResolvesAssetUrls;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'level_id',
        'balance',
        'user_type',
        'country',
        'city',
        'address',
        'kyc_status',
        'total_sales',
        'withdraw_method_id',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
            'kyc_status' => 'boolean',
            'total_sales' => 'integer',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function authorApplications(): HasMany
    {
        return $this->hasMany(AuthorApplication::class);
    }

    public function latestAuthorApplication(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(AuthorApplication::class)->latestOfMany();
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function avatarUrl(): string
    {
        return $this->assetUrl($this->avatar, 'default/avatar.png');
    }

    public function isAuthor(): bool
    {
        return $this->user_type === UserType::Author->value;
    }
}
