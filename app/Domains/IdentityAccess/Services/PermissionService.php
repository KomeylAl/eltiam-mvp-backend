<?php

namespace App\Domains\IdentityAccess\Services;

use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Permission;

class PermissionService extends AbstractService
{
    public function list(int $perPage = 25): LengthAwarePaginator
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function find(int $id): Permission
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->findOrFail($id);
    }
}
