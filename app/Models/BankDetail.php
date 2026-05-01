<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'account_name',
        'account_number',
        'routing_number',
        'iban',
        'swift',
        'bank_address',
        'currency',
        'country',
        'active',
        'metadata',
    ];

    protected $casts = [
        'active' => 'boolean',
        'metadata' => 'array',
    ];

    protected $appends = [
        'swift_code',
        'is_active',
    ];

    public function getSwiftCodeAttribute(): ?string
    {
        return $this->swift;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool) $this->active;
    }
}