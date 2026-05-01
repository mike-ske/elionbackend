<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'symbol',
        'side',
        'status',
        'quantity',
        'margin',
        'leverage',
        'entry_price',
        'current_price',
        'close_price',
        'take_profit',
        'stop_loss',
        'fees',
        'pnl',
        'opened_at',
        'closed_at',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'quantity' => 'decimal:8',
        'margin' => 'decimal:2',
        'leverage' => 'decimal:2',
        'entry_price' => 'decimal:8',
        'current_price' => 'decimal:8',
        'close_price' => 'decimal:8',
        'take_profit' => 'decimal:8',
        'stop_loss' => 'decimal:8',
        'fees' => 'decimal:2',
        'pnl' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'related_id')
            ->where('related_type', self::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function calculateUnrealizedPnl(?float $price = null): float
    {
        $price = $price ?? (float) $this->current_price;
        $entry = (float) $this->entry_price;
        $qty = (float) $this->quantity;
        $leverage = max((float) $this->leverage, 1);

        $difference = $this->side === 'sell'
            ? $entry - $price
            : $price - $entry;

        return round($difference * $qty * $leverage - (float) $this->fees, 2);
    }

    public function closeAtPrice(float $price): float
    {
        $this->current_price = $price;
        $this->close_price = $price;
        $this->pnl = $this->calculateUnrealizedPnl($price);
        $this->status = 'closed';
        $this->closed_at = now();

        return (float) $this->pnl;
    }
}