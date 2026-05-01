<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'symbol',
        'alert_type',
        'target_price',
        'current_price',
        'channel',
        'status',
        'triggered_at',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'target_price' => 'decimal:2',
        'current_price' => 'decimal:2',
        'triggered_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}