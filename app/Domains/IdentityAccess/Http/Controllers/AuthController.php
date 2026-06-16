<?php

namespace App\Domains\IdentityAccess\Http\Controllers;

use App\Domains\IdentityAccess\Http\Requests\LoginRequest;
use App\Domains\IdentityAccess\Http\Resources\PermissionResource;
use App\Domains\IdentityAccess\Http\Resources\RoleResource;
use App\Domains\IdentityAccess\Http\Resources\UserResource;
use App\Domains\IdentityAccess\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends IdentityController
{
    public function __construct(
        private AuthService $authService,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            $request->validated('email'),
            $request->validated('password'),
        );

        $user = $result['user'];

        return $this->success([
            'user' => UserResource::make($user)->resolve(),
            'roles' => RoleResource::collection($user->roles)->resolve(),
            'permissions' => PermissionResource::collection($user->getAllPermissions())->resolve(),
            'token' => $result['token'],
        ], 'Login successful');
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var \App\Domains\IdentityAccess\Models\User $user */
        $user = $request->user();

        $this->authService->logout($user);

        return $this->success(null, 'Logout successful');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var \App\Domains\IdentityAccess\Models\User $user */
        $user = $request->user();

        $profile = $this->authService->me($user);

        return $this->success(
            UserResource::make($profile)->resolve(),
            'Profile retrieved successfully',
        );
    }
}
