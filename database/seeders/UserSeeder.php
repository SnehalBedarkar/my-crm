<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::where('slug', 'default')->first();

        if (! $tenant) {
            $this->command?->warn('Default tenant was not seeded.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => 'bedarkarsnehal263@gmail.com'],
            [
                'tenant_id' => $tenant->id,
                'name' => 'Snehal Prakash Bedarkar',
                'password' => 'LocalDevOnly!123',
            ]
        );

        $adminRole = Role::withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->id)
            ->where('slug', 'admin')
            ->first();

        if ($adminRole) {
            $user->roles()->sync([$adminRole->id]);
        }
    }
}
