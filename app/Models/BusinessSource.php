<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessSource extends Model
{
    protected $fillable = [
        'business_id',
        'source_type',
        'url',
        'original_filename',
        'storage_path',
        'file_hash',
        'mime_type',
        'status',
        'metadata',
        'error_message',
        'processed_at',
        'extracted_text',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function facts(): HasMany
    {
        return $this->hasMany(SourceFact::class);
    }
}