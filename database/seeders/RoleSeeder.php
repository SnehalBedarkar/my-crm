<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure permission records exist.
        $this->call(PermissionSeeder::class);

        // Platform Superadmin
        $superadmin = Role::withoutGlobalScope(TenantScope::class)
            ->firstOrCreate(
                [
                    'tenant_id' => null,
                    'slug' => 'platform-superadmin',
                ],
                [
                    'name' => 'Platform Superadmin',
                    'is_active' => true,
                    'is_system' => true,
                ]
            );

        $superadmin->permissions()->sync(
            Permission::whereIn('slug', [
                'tenants.view',
                'tenants.create',
                'tenants.update',
                'tenants.delete',
            ])->pluck('id')->all()
        );

        // Default roles for each tenant
        $tenantRoles = [
            'admin' => [
                'name' => 'Admin',
                'permissions' => [
                    'users.view',
                    'users.create',
                    'users.update',
                    'users.delete',
                    'users.assign_roles',
                    'roles.view',
                    'roles.create',
                    'roles.update',
                    'roles.delete',
                    'roles.assign_permissions',
                    'leads.view',
                    'leads.create',
                    'leads.update',
                    'leads.delete',
                    'leads.assign',
                    'properties.view',
                    'properties.create',
                    'properties.update',
                    'properties.delete',
                ],
            ],

            'manager' => [
                'name' => 'Manager',
                'permissions' => [
                    'leads.view',
                    'leads.create',
                    'leads.update',
                    'leads.assign',
                    'properties.view',
                ],
            ],

            'agent' => [
                'name' => 'Agent',
                'permissions' => [
                    'leads.view',
                    'leads.create',
                    'leads.update',
                    'properties.view',
                ],
            ],
        ];

        foreach (Tenant::all() as $tenant) {

            foreach ($tenantRoles as $slug => $data) {

                $role = Role::withoutGlobalScope(TenantScope::class)
                    ->firstOrCreate(
                        [
                            'tenant_id' => $tenant->id,
                            'slug' => $slug,
                        ],
                        [
                            'name' => $data['name'],
                            'is_active' => true,
                            'is_system' => true,
                        ]
                    );

                $permissionIds = Permission::whereIn(
                    'slug',
                    $data['permissions']
                )->pluck('id')->all();

                $role->permissions()->sync($permissionIds);
            }
        }
    }
}
