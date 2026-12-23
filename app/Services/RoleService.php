<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleService
{
    public function rolesList(): Collection
    {
        return Role::select('id', 'name')->get();
    }

    public function create(array $data): Role
    {
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = true;
        $data['is_system'] = false;

        return Role::create($data);
    }

    public function show(Role $role): Role
    {
        return $role;
    }

    public function update(Role $role, array $data): Role
    {
        abort_if(
            $role->is_system,
            403,
            'System roles cannot be modified.'
        );

        $role->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return $role;
    }

    public function delete(Role $role): void
    {
        abort_if(
            $role->is_system,
            403,
            'System roles cannot be deleted.'
        );

        abort_if(
            $role->users()->exists(),
            409,
            'This role is assigned to users.'
        );

        $role->delete();
    }

    /**
     * Replace the permissions assigned to a custom role.
     *
     * @param  array<int, int|string>  $permissionIds
     */
    public function syncPermissions(Role $role, array $permissionIds): Role
    {
        return DB::transaction(function () use ($role, $permissionIds): Role {
            $role->permissions()->sync($permissionIds);

            return $role->load('permissions:id,name,slug');
        });
    }
}