<?php

namespace App\Domains\IdentityAccess\Http\Controllers;

use App\Domains\IdentityAccess\Data\CreateRoleData;
use App\Domains\IdentityAccess\Data\UpdateRoleData;
use App\Domains\IdentityAccess\Http\Requests\StoreRoleRequest;
use App\Domains\IdentityAccess\Http\Requests\UpdateRoleRequest;
use App\Domains\IdentityAccess\Http\Resources\RoleResource;
use App\Domains\IdentityAccess\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends IdentityController
{
    public function __construct(
        private RoleService $roleService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Role::class);

        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $roles = $this->roleService->list($perPage);

        return $this->success(
            RoleResource::collection($roles->items())->resolve(),
            'Roles retrieved successfully',
            200,
            [
                'current_page' => $roles->currentPage(),
                'last_page' => $roles->lastPage(),
                'per_page' => $roles->perPage(),
                'total' => $roles->total(),
            ],
        );
    }

    public function show(Role $role): JsonResponse
    {
        $this->authorize('view', $role);

        $role = $this->roleService->find($role->id);

        return $this->success(
            RoleResource::make($role)->resolve(),
            'Role retrieved successfully',
        );
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $this->authorize('create', Role::class);

        $role = $this->roleService->create(CreateRoleData::fromArray($request->validated()));

        return $this->success(
            RoleResource::make($role)->resolve(),
            'Role created successfully',
            201,
        );
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $this->authorize('update', $role);

        $role = $this->roleService->update($role, UpdateRoleData::fromArray($request->validated()));

        return $this->success(
            RoleResource::make($role)->resolve(),
            'Role updated successfully',
        );
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->authorize('delete', $role);

        $this->roleService->delete($role);

        return $this->success(null, 'Role deleted successfully');
    }
}
