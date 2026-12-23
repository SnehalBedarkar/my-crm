<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tenant to which the user belongs.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Roles assigned to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'user_role',
            'user_id',
            'role_id'
        );
    }

    /**
     * Check if the user has an active role.
     */
    public function hasRole(string $slug): bool
    {
        return $this->roles()
            ->withoutGlobalScope(TenantScope::class)
            ->where('roles.slug', $slug)
            ->where('roles.is_active', true)
            ->where('roles.tenant_id', $this->tenant_id)
            ->exists();
    }

    /**
     * Check if the user has a permission
     * through an active role.
     */
    public function hasPermission(string $slug): bool
    {
        return $this->roles()
            ->withoutGlobalScope(TenantScope::class)
            ->where('roles.is_active', true)
            ->where('roles.tenant_id', $this->tenant_id)
            ->whereHas('permissions', function ($query) use ($slug) {
                $query->where('permissions.slug', $slug);
            })
            ->exists();
    }
}
