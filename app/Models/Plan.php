<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'min_amount', 'max_amount', 'target_return', 'currency', 'active', 'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'active' => 'boolean',
    ];
}
