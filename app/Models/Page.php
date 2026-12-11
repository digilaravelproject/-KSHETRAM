<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title', 'uri', 'view_name', 'kind', 'content_html', 'updated_by',
    ];

    public function getRouteUrlAttribute(): string
    {
        return url($this->uri);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
