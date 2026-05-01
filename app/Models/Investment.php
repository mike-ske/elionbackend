<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'investment_plan_id',
        'reference',
        'amount',
        'expected_return',
        'profit',
        'status',
        'started_at',
        'matures_at',
        'completed_at',
        'auto_reinvest',
        'notes',
        'plan_snapshot',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expected_return' => 'decimal:2',
        'profit' => 'decimal:2',
        'started_at' => 'datetime',
        'matures_at' => 'datetime',
        'completed_at' => 'datetime',
        'auto_reinvest' => 'boolean',
        'plan_snapshot' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(InvestmentPlan::class, 'investment_plan_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'related_id')
            ->where('related_type', self::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'active']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}