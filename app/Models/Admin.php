<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = [
        'active' => true,
        // Null marks an administrator created before RBAC was introduced.
        'permissions' => null,
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'active',
        'is_super_admin',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'active' => 'boolean',
            'is_super_admin' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function hasPermission(string $permission): bool
    {
        return $this->is_super_admin || $this->permissions === null || in_array($permission, $this->permissions, true);
    }

    public function landingRoute(): string
    {
        $destinations = [
            'dashboard.view' => 'admin.dashboard',
            'website.view' => 'admin.themes.index',
            'catalog.view' => 'admin.catalog.index',
            'call_requests.view' => 'admin.call-requests.index',
            'project_enquiries.view' => 'admin.project-enquiries.index',
            'access_rights.view' => 'admin.access-rights.index',
        ];

        foreach ($destinations as $permission => $route) {
            if ($this->hasPermission($permission)) {
                return $route;
            }
        }

        return 'admin.profile.edit';
    }
}
