<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Business extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'city',
        'business_type',
        'description',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(BusinessSource::class);
    }

    public function facts(): HasMany
    {
        return $this->hasMany(SourceFact::class);
    }

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}