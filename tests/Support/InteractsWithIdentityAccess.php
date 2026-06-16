<?php

namespace Tests\Support;

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Laravel\Sanctum\Sanctum;

trait InteractsWithIdentityAccess
{
    protected function seedIdentityAccess(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(RoleSeeder::class);
    }

    protected function createSuperAdminUser(): User
    {
        $user = User::factory()->create([
            'email' => 'admin@eltiam.test',
            'phone' => '+10000000099',
        ]);

        $user->assignRole(Role::SuperAdmin->value);

        return $user->fresh(['roles', 'permissions']);
    }

    protected function actingAsSuperAdminUser(): User
    {
        $user = $this->createSuperAdminUser();
        Sanctum::actingAs($user);

        return $user;
    }

    /**
     * @param  list<string>  $permissions
     */
    protected function actingAsUserWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo($permissions);
        Sanctum::actingAs($user->fresh(['roles', 'permissions']));

        return $user;
    }
}
