<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallRequest extends Model
{
    protected $fillable = [
        'name', 'mobile', 'email', 'interest', 'preferred_time', 'message', 'source', 'status', 'payload',
    ];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }
}
