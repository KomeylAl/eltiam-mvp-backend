<?php

namespace App\Domains\Organizations\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use App\Shared\Services\AbstractService;

class OrganizationRoleSyncService extends AbstractService
{
    /**
     * @var list<string>
     */
    private const ORGANIZATION_ROLES = [
        Role::OrganizationAdmin->value,
        Role::Therapist->value,
        Role::Patient->value,
    ];

    public function syncUserRoles(User $user): void
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return;
        }

        $membershipRoles = $user->organizationMemberships()
            ->pluck('role_in_organization')
            ->all();

        if ($user->ownedOrganizations()->exists()) {
            $membershipRoles[] = Role::OrganizationAdmin->value;
        }

        $expectedRoles = array_values(array_unique(array_intersect(
            $membershipRoles,
            self::ORGANIZATION_ROLES,
        )));

        foreach (self::ORGANIZATION_ROLES as $organizationRole) {
            if (in_array($organizationRole, $expectedRoles, true)) {
                if (! $user->hasRole($organizationRole)) {
                    $user->assignRole($organizationRole);
                }

                continue;
            }

            if ($user->hasRole($organizationRole)) {
                $user->removeRole($organizationRole);
            }
        }
    }

    public function syncForMembershipChange(User $user, ?string $previousRole = null): void
    {
        $this->syncUserRoles($user);
    }
}
