<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function assignRoles(User $actor, User $target): bool
    {
        return $actor->tenant_id !== null
            && $actor->id !== $target->id
            && $actor->tenant_id === $target->tenant_id
            && (bool) $actor->tenant?->is_active
            && $actor->hasPermission('users.assign_roles');
    }
}
