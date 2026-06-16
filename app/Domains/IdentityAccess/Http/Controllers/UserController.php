<?php

namespace App\Domains\IdentityAccess\Http\Controllers;

use App\Domains\IdentityAccess\Data\CreateUserData;
use App\Domains\IdentityAccess\Data\UpdateUserData;
use App\Domains\IdentityAccess\Http\Requests\StoreUserRequest;
use App\Domains\IdentityAccess\Http\Requests\UpdateUserRequest;
use App\Domains\IdentityAccess\Http\Resources\UserResource;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\IdentityAccess\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends IdentityController
{
    public function __construct(
        private UserService $userService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $users = $this->userService->list($perPage);

        return $this->success(
            UserResource::collection($users->items())->resolve(),
            'Users retrieved successfully',
            200,
            [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        );
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        $user = $this->userService->find($user->id);

        return $this->success(
            UserResource::make($user)->resolve(),
            'User retrieved successfully',
        );
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $user = $this->userService->create(CreateUserData::fromArray($request->validated()));

        return $this->success(
            UserResource::make($user)->resolve(),
            'User created successfully',
            201,
        );
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);

        $user = $this->userService->update($user, UpdateUserData::fromArray($request->validated()));

        return $this->success(
            UserResource::make($user)->resolve(),
            'User updated successfully',
        );
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);

        return $this->success(null, 'User deleted successfully');
    }
}
