<?php

namespace App\Policies;

use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null
            && (bool) $user->tenant?->is_active
            && $user->hasPermission('roles.assign_permissions');
    }
}
