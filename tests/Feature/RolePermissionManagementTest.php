<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private User $admin;

    private Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create([
            'name' => 'Acme',
            'slug' => 'acme',
            'is_active' => true,
        ]);

        app(TenantContext::class)->setTenantId($this->tenant->id);

        (new PermissionSeeder)->run();

        $this->adminRole = $this->createRole($this->tenant, 'admin');
        $this->adminRole->permissions()->sync(
            Permission::whereIn('slug', [
                'roles.assign_permissions',
                'users.assign_roles',
            ])->pluck('id')
        );

        $this->admin = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Tenant Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $this->admin->roles()->attach($this->adminRole);
    }

    public function test_admin_can_replace_role_permissions_and_clear_them(): void
    {
        Sanctum::actingAs($this->admin);
        $role = $this->createRole($this->tenant, 'sales');

        $permissionIds = Permission::whereIn('slug', [
            'leads.view',
            'properties.view',
        ])->pluck('id')->all();

        $this->putJson(
            "/api/v1/roles/{$role->id}/permissions",
            ['permission_ids' => $permissionIds]
        )->assertOk()
            ->assertJsonCount(2, 'data.permissions');

        $this->assertEqualsCanonicalizing(
            $permissionIds,
            $role->fresh()->permissions()->pluck('permissions.id')->all()
        );

        $this->putJson(
            "/api/v1/roles/{$role->id}/permissions",
            ['permission_ids' => []]
        )->assertOk()
            ->assertJsonCount(0, 'data.permissions');
    }

    public function test_user_without_assignment_permission_cannot_assign_permissions(): void
    {
        $user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Agent',
            'email' => 'agent@example.test',
            'password' => 'password',
        ]);

        Sanctum::actingAs($user);

        $this->putJson(
            "/api/v1/roles/{$this->adminRole->id}/permissions",
            ['permission_ids' => []]
        )->assertForbidden();
    }

    public function test_admin_can_assign_roles_to_another_user_in_the_same_tenant(): void
    {
        $target = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Agent',
            'email' => 'agent@example.test',
            'password' => 'password',
        ]);
        $agentRole = $this->createRole($this->tenant, 'agent');

        Sanctum::actingAs($this->admin);

        $this->putJson(
            "/api/v1/users/{$target->id}/roles",
            ['role_ids' => [$agentRole->id]]
        )->assertOk()
            ->assertJsonPath('data.roles.0.id', $agentRole->id);

        $this->assertDatabaseHas('user_role', [
            'user_id' => $target->id,
            'role_id' => $agentRole->id,
        ]);
    }

    public function test_admin_cannot_assign_roles_across_tenants_or_to_themselves(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Other tenant',
            'slug' => 'other',
            'is_active' => true,
        ]);
        $crossTenantRole = $this->createRole($otherTenant, 'other-role');

        Sanctum::actingAs($this->admin);

        $this->putJson(
            "/api/v1/users/{$this->admin->id}/roles",
            ['role_ids' => [$this->adminRole->id]]
        )->assertForbidden();

        $target = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Agent',
            'email' => 'agent@example.test',
            'password' => 'password',
        ]);

        $this->putJson(
            "/api/v1/users/{$target->id}/roles",
            ['role_ids' => [$crossTenantRole->id]]
        )->assertUnprocessable()
            ->assertJsonValidationErrors('role_ids.0');
    }

    public function test_only_role_permission_managers_can_view_permission_catalog(): void
    {
        Sanctum::actingAs($this->admin);

        $this->getJson('/api/v1/permissions')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'roles.assign_permissions']);
    }

    private function createRole(Tenant $tenant, string $slug): Role
    {
        app(TenantContext::class)->setTenantId($tenant->id);

        return Role::withoutGlobalScope(TenantScope::class)->create([
            'tenant_id' => $tenant->id,
            'name' => ucfirst($slug),
            'slug' => $slug,
            'is_active' => true,
            'is_system' => false,
        ]);
    }
}
