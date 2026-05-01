<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'status',
        'wallet_balance',
        'avatar_url',
        'kyc_status',
        'kyc_level',
        'country',
        'timezone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'wallet_balance' => 'decimal:2',
    ];

    public function getBalanceAttribute(): float
    {
        return (float) ($this->attributes['wallet_balance'] ?? $this->attributes['balance'] ?? 0);
    }

    public function setBalanceAttribute($value): void
    {
        $this->attributes['wallet_balance'] = $value;
    }

    public function getWalletBalanceAttribute(): float
    {
        return (float) ($this->attributes['wallet_balance'] ?? $this->attributes['balance'] ?? 0);
    }

    public function setWalletBalanceAttribute($value): void
    {
        $this->attributes['wallet_balance'] = $value;
    }

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class);
    }

    public function watchlistItems(): HasMany
    {
        return $this->hasMany(WatchlistItem::class);
    }

    public function marketAlerts(): HasMany
    {
        return $this->hasMany(MarketAlert::class);
    }

    public function uploads(): HasMany
    {
        return $this->hasMany(UploadRecord::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(CryptoDeposit::class);
    }

    public function withdrawalRequests(): HasMany
    {
        return $this->hasMany(WithdrawalRequest::class);
    }

    public function availableBalance(): float
    {
        return (float) $this->wallet_balance;
    }

    public function adjustWalletBalance(float $amount): void
    {
        $this->wallet_balance = round($this->availableBalance() + $amount, 2);
    }
}
