<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /**
     * Check whether the user belongs to an
     * active tenant and, optionally, whether
     * the role belongs to that tenant.
     */
    private function belongsToActiveTenant(
        User $user,
        ?Role $role = null
    ): bool {
        if ($user->tenant_id === null) {
            return false;
        }

        if (! (bool) $user->tenant?->is_active) {
            return false;
        }

        if ($role !== null &&
            $user->tenant_id !== $role->tenant_id) {
            return false;
        }

        return true;
    }

    /**
     * View the list of roles.
     */
    public function viewAny(User $user): bool
    {
        return $this->belongsToActiveTenant($user)
            && $user->hasPermission('roles.view');
    }

    /**
     * View a specific role.
     */
    public function view(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->trashed()
            && $user->hasPermission('roles.view');
    }

    /**
     * Create a new role.
     */
    public function create(User $user): bool
    {
        return $this->belongsToActiveTenant($user)
            && $user->hasPermission('roles.create');
    }

    /**
     * Update an existing role.
     */
    public function update(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->is_system
            && ! $role->trashed()
            && $user->hasPermission('roles.update');
    }

    /**
     * Soft-delete a role.
     */
    public function delete(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->is_system
            && ! $role->trashed()
            && $user->hasPermission('roles.delete');
    }

    /**
     * Restore a soft-deleted role.
     */
    public function restore(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->is_system
            && $role->trashed()
            && $user->hasPermission('roles.restore');
    }

    /**
     * Permanently delete a soft-deleted role.
     */
    public function forceDelete(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->is_system
            && $role->trashed()
            && $user->hasPermission('roles.force_delete');
    }

    /**
     * Assign permissions to a custom role.
     */
    public function assignPermissions(User $user, Role $role): bool
    {
        return $this->belongsToActiveTenant($user, $role)
            && ! $role->is_system
            && ! $role->trashed()
            && $user->hasPermission('roles.assign_permissions');
    }
}
