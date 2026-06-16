<?php

namespace App\Domains\IdentityAccess\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Services\AbstractService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService extends AbstractService
{
    /**
     * @return array{user: User, token: string}
     */
    public function login(string $email, string $password, string $tokenName = 'api-token'): array
    {
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['This account has been deactivated.'],
            ]);
        }

        $token = $user->createToken($tokenName)->plainTextToken;

        return [
            'user' => $user->load('roles'),
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token !== null) {
            $token->delete();
        }
    }

    public function me(User $user): User
    {
        $user->load('roles');

        return $user;
    }
}
