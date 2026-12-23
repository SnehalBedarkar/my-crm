<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // User Management
            'users.view' => 'View Users',
            'users.create' => 'Create Users',
            'users.update' => 'Update Users',
            'users.delete' => 'Delete Users',
            'users.assign_roles' => 'Assign User Roles',

            // Role Management
            'roles.view' => 'View Roles',
            'roles.create' => 'Create Roles',
            'roles.update' => 'Update Roles',
            'roles.delete' => 'Delete Roles',
            'roles.assign_permissions' => 'Assign Role Permissions',

            // Lead Management
            'leads.view' => 'View Leads',
            'leads.create' => 'Create Leads',
            'leads.update' => 'Update Leads',
            'leads.delete' => 'Delete Leads',
            'leads.assign' => 'Assign Leads',

            // Property Management
            'properties.view' => 'View Properties',
            'properties.create' => 'Create Properties',
            'properties.update' => 'Update Properties',
            'properties.delete' => 'Delete Properties',

            // Tenant Management (Platform Only)
            'tenants.view' => 'View Tenants',
            'tenants.create' => 'Create Tenants',
            'tenants.update' => 'Update Tenants',
            'tenants.delete' => 'Delete Tenants',
        ];

        foreach ($permissions as $slug => $name) {
            Permission::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }
    }
}
