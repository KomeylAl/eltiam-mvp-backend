<?php

namespace App\Domains\IdentityAccess\Http\Controllers;

use App\Domains\IdentityAccess\Http\Resources\PermissionResource;
use App\Domains\IdentityAccess\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends IdentityController
{
    public function __construct(
        private PermissionService $permissionService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Permission::class);

        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $permissions = $this->permissionService->list($perPage);

        return $this->success(
            PermissionResource::collection($permissions->items())->resolve(),
            'Permissions retrieved successfully',
            200,
            [
                'current_page' => $permissions->currentPage(),
                'last_page' => $permissions->lastPage(),
                'per_page' => $permissions->perPage(),
                'total' => $permissions->total(),
            ],
        );
    }

    public function show(Permission $permission): JsonResponse
    {
        $this->authorize('view', $permission);

        $permission = $this->permissionService->find($permission->id);

        return $this->success(
            PermissionResource::make($permission)->resolve(),
            'Permission retrieved successfully',
        );
    }
}
