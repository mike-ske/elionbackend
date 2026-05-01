<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class InvestmentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'slug',
        'name',
        'subtitle',
        'description',
        'lock_days',
        'min_amount',
        'max_amount',
        'roi_percent',
        'daily_profit_percent',
        'withdrawal_frequency',
        'featured',
        'active',
        'risk_level',
        'category',
        'icon',
        'banner_url',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'lock_days' => 'integer',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'roi_percent' => 'decimal:2',
        'daily_profit_percent' => 'decimal:2',
        'featured' => 'boolean',
        'active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    protected $appends = [
        'duration_days',
        'status',
    ];

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function estimatedReturn(float $amount): float
    {
        return round($amount + ($amount * ((float) $this->roi_percent / 100)), 2);
    }

    public function profitForAmount(float $amount): float
    {
        return round($amount * ((float) $this->roi_percent / 100), 2);
    }

    public function makeSlug(): void
    {
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->name);
        }
    }

    // Accessor to provide compatibility with frontend naming (duration_days)
    public function getDurationDaysAttribute()
    {
        return $this->lock_days;
    }

    // Accessor to provide a status string expected by frontend (active/inactive)
    public function getStatusAttribute()
    {
        if (array_key_exists('active', $this->attributes)) {
            return $this->active ? 'active' : 'inactive';
        }

        return $this->attributes['status'] ?? 'inactive';
    }

    public function getActiveAttribute($value): bool
    {
        if (!is_null($value)) {
            return (bool) $value;
        }

        return ($this->attributes['status'] ?? 'inactive') === 'active';
    }

    public function setDurationDaysAttribute($value): void
    {
        $this->attributes['lock_days'] = $value;
    }
}
