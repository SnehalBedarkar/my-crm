<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserRoleService
{
    /**
     * Replace the roles assigned to a user.
     *
     * @param  array<int, int|string>  $roleIds
     */
    public function syncRoles(User $user, array $roleIds): User
    {
        return DB::transaction(function () use ($user, $roleIds): User {
            $user->roles()->sync($roleIds);

            return $user->load('roles:id,name,slug');
        });
    }
}
