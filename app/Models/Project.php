<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'builder_id', 'page_id', 'name', 'slug', 'status', 'location', 'starting_price',
        'rera_number', 'hero_image', 'configuration', 'carpet_area', 'possession',
        'elevation', 'total_units', 'summary', 'overview', 'highlights', 'gallery_images',
        'active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'highlights' => 'array', 'gallery_images' => 'array'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function builder(): BelongsTo
    {
        return $this->belongsTo(Builder::class);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(ProjectEnquiry::class);
    }
}
