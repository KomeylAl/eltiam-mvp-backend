<?php

namespace Database\Seeders;

use App\Domains\IdentityAccess\Data\PermissionDefinition;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionDefinition::roleAssignments() as $roleName => $permissions) {
            $role = Role::query()->firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            if ($permissions === []) {
                continue;
            }

            $permissionModels = Permission::query()
                ->whereIn('name', $permissions)
                ->where('guard_name', 'web')
                ->get();

            $role->syncPermissions($permissionModels);
        }
    }
}
