<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UploadRecord extends Model
{
    use HasFactory;

    protected $table = 'uploads';

    protected $fillable = [
        'user_id',
        'type',
        'category',
        'provider',
        'public_id',
        'path',
        'url',
        'mime_type',
        'size',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'metadata',
    ];

    protected $casts = [
        'size' => 'integer',
        'reviewed_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}