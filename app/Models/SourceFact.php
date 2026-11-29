<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SourceFact extends Model
{
    protected $fillable = [
        'business_id',
        'business_source_id',
        'fact_key',
        'fact_value',
        'confidence',
        'verification_status',
        'is_user_confirmed',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:4',
            'is_user_confirmed' => 'boolean',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(BusinessSource::class, 'business_source_id');
    }
}