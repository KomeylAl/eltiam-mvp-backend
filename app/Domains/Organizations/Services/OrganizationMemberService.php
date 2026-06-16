<?php

namespace App\Domains\Organizations\Services;

use App\Domains\Organizations\Data\AddOrganizationMemberData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Shared\Services\AbstractService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class OrganizationMemberService extends AbstractService
{
    public function __construct(
        private OrganizationRoleSyncService $roleSyncService,
    ) {}

    /**
     * @return Collection<int, OrganizationMember>
     */
    public function list(Organization $organization): Collection
    {
        return $organization->members()
            ->with('user')
            ->latest('joined_at')
            ->get();
    }

    public function add(Organization $organization, AddOrganizationMemberData $data): OrganizationMember
    {
        return $this->transaction(function () use ($organization, $data): OrganizationMember {
            if ($organization->members()->where('user_id', $data->userId)->exists()) {
                throw ValidationException::withMessages([
                    'user_id' => ['User is already a member of this organization.'],
                ]);
            }

            $member = OrganizationMember::query()->create([
                'organization_id' => $organization->id,
                'user_id' => $data->userId,
                'role_in_organization' => $data->roleInOrganization,
                'joined_at' => now(),
            ])->load('user');

            $this->roleSyncService->syncForMembershipChange($member->user);

            return $member;
        });
    }

    public function remove(Organization $organization, int $userId): void
    {
        $member = $organization->members()
            ->where('user_id', $userId)
            ->first();

        if ($member === null) {
            abort(404, 'Member not found.');
        }

        if ((int) $organization->owner_user_id === $userId) {
            throw ValidationException::withMessages([
                'user_id' => ['Organization owner cannot be removed.'],
            ]);
        }

        $user = $member->user;
        $removedRole = $member->role_in_organization;

        $member->delete();

        if ($user !== null) {
            $this->roleSyncService->syncForMembershipChange($user, $removedRole);
        }
    }
}
