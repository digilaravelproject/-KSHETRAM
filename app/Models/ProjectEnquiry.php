<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectEnquiry extends Model
{
    protected $fillable = [
        'project_id', 'name', 'mobile', 'email', 'preferred_configuration',
        'message', 'status', 'ip_address',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
