<?php

namespace App\Domains\IdentityAccess\Services;

use App\Domains\IdentityAccess\Data\CreateRoleData;
use App\Domains\IdentityAccess\Data\UpdateRoleData;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService extends AbstractService
{
    public function list(int $perPage = 25): LengthAwarePaginator
    {
        return Role::query()
            ->with('permissions')
            ->where('guard_name', 'web')
            ->latest('id')
            ->paginate($perPage);
    }

    public function find(int $id): Role
    {
        return Role::query()
            ->with('permissions')
            ->where('guard_name', 'web')
            ->findOrFail($id);
    }

    public function create(CreateRoleData $data): Role
    {
        return $this->transaction(function () use ($data): Role {
            $role = Role::query()->create([
                'name' => $data->name,
                'guard_name' => 'web',
            ]);

            if ($data->permissions !== []) {
                $this->syncPermissions($role, $data->permissions);
            }

            return $role->load('permissions');
        });
    }

    public function update(Role $role, UpdateRoleData $data): Role
    {
        return $this->transaction(function () use ($role, $data): Role {
            if ($data->name !== null) {
                $role->update(['name' => $data->name]);
            }

            if ($data->permissions !== null) {
                $this->syncPermissions($role, $data->permissions);
            }

            return $role->fresh('permissions');
        });
    }

    public function delete(Role $role): void
    {
        if (in_array($role->name, ['super_admin', 'organization_admin', 'therapist', 'patient'], true)) {
            throw ValidationException::withMessages([
                'role' => ['System roles cannot be deleted.'],
            ]);
        }

        $role->delete();
    }

    /**
     * @param  list<string>  $permissionNames
     */
    private function syncPermissions(Role $role, array $permissionNames): void
    {
        $permissions = Permission::query()
            ->whereIn('name', $permissionNames)
            ->where('guard_name', 'web')
            ->get();

        $role->syncPermissions($permissions);
    }
}
