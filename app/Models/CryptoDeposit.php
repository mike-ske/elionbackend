<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CryptoDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'price_currency',
        'pay_currency',
        'payment_id',
        'payment_status',
        'pay_address',
        'pay_amount',
        'pay_currency_rate',
        'payment_url',
        'order_id',
        'description',
        'ipn_callback_url',
        'provider_payload',
        'status',
        'requested_at',
        'approved_at',
        'rejected_at',
        'completed_at',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'pay_amount' => 'decimal:8',
        'pay_currency_rate' => 'decimal:8',
        'provider_payload' => 'array',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}