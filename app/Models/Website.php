<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Website extends Model
{
    protected $fillable = [
        'business_id',
        'slug',
        'title',
        'status',
        'theme',
        'seo_data',
        'design_settings',
        'generated_html',
        'generated_css',
        'published_at',
        'visit_count',
    ];

    protected function casts(): array
    {
        return [
            'seo_data' => 'array',
            'design_settings' => 'array',
            'published_at' => 'datetime',
            'visit_count' => 'integer',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(WebsiteSection::class);
    }
}