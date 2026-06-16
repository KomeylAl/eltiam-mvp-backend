<?php

namespace App\Domains\IdentityAccess\Services;

use App\Domains\IdentityAccess\Data\CreateUserData;
use App\Domains\IdentityAccess\Data\UpdateUserData;
use App\Domains\IdentityAccess\Models\User;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService extends AbstractService
{
    public function list(int $perPage = 25): LengthAwarePaginator
    {
        return User::query()
            ->with('roles')
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): User
    {
        return User::query()
            ->with('roles', 'permissions')
            ->findOrFail($id);
    }

    public function create(CreateUserData $data): User
    {
        return $this->transaction(function () use ($data): User {
            $user = User::query()->create([
                'first_name' => $data->firstName,
                'last_name' => $data->lastName,
                'email' => $data->email,
                'phone' => $data->phone,
                'password' => $data->password,
                'is_active' => $data->isActive,
            ]);

            if ($data->roles !== []) {
                $user->syncRoles($data->roles);
                $this->logRoleSync($user, $data->roles);
            }

            return $user->load('roles', 'permissions');
        });
    }

    public function update(User $user, UpdateUserData $data): User
    {
        return $this->transaction(function () use ($user, $data): User {
            $attributes = array_filter([
                'first_name' => $data->firstName,
                'last_name' => $data->lastName,
                'email' => $data->email,
                'phone' => $data->phone,
                'password' => $data->password,
                'is_active' => $data->isActive,
            ], fn (mixed $value): bool => $value !== null);

            if ($attributes !== []) {
                $user->update($attributes);
            }

            if ($data->roles !== null) {
                $previousRoles = $user->roles->pluck('name')->all();
                $user->syncRoles($data->roles);
                $this->logRoleChanges($user, $previousRoles, $data->roles);
            }

            return $user->fresh(['roles', 'permissions']);
        });
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    /**
     * @param  list<string>  $roles
     */
    private function logRoleSync(User $user, array $roles): void
    {
        foreach ($roles as $role) {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties(['role' => $role])
                ->log('role assigned');
        }
    }

    /**
     * @param  list<string>  $previousRoles
     * @param  list<string>  $newRoles
     */
    private function logRoleChanges(User $user, array $previousRoles, array $newRoles): void
    {
        $added = array_diff($newRoles, $previousRoles);
        $removed = array_diff($previousRoles, $newRoles);

        foreach ($added as $role) {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties(['role' => $role])
                ->log('role assigned');
        }

        foreach ($removed as $role) {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties(['role' => $role])
                ->log('role removed');
        }
    }
}
