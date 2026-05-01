<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'investment_id', 'ticker', 'side', 'size', 'entry_price', 'current_price', 'pnl', 'status','metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function investment() { return $this->belongsTo(Investment::class); }
}
