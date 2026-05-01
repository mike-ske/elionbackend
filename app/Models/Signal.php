<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signal extends Model
{
    protected $fillable = [
        'title',
        'asset',
        'direction',
        'strength',
        'description',
        'expiry_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expiry_at' => 'datetime',
        ];
    }
}
