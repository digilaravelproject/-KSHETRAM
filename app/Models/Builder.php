<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Builder extends Model
{
    protected $fillable = [
        'page_id', 'name', 'slug', 'logo_path', 'intro', 'years_experience',
        'sqft_delivered', 'happy_families', 'benefits', 'active',
    ];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'benefits' => 'array'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class)->orderBy('sort_order');
    }
}
