<?php

namespace App\Domains\Organizations\Policies;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class OrganizationPolicy
{
    use ManagesOrganizationAccess;

    public function viewAny(User $user): bool
    {
        return $user->can('organizations.view');
    }

    public function view(User $user, Organization $organization): bool
    {
        if (! $user->can('organizations.view')) {
            return false;
        }

        return $this->userCanAccessOrganization($user, $organization);
    }

    public function create(User $user): bool
    {
        return $user->can('organizations.create');
    }

    public function update(User $user, Organization $organization): bool
    {
        if (! $user->can('organizations.update')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function delete(User $user, Organization $organization): bool
    {
        if (! $user->can('organizations.delete')) {
            return false;
        }

        return $user->hasRole(Role::SuperAdmin->value);
    }

    public function viewMembers(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_members.view')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function addMember(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_members.manage')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function removeMember(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_members.manage')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function viewSettings(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_settings.view')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function updateSettings(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_settings.update')) {
            return false;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function viewSubscription(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_subscriptions.view')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $this->userCanManageOrganization($user, $organization);
    }

    public function updateSubscription(User $user, Organization $organization): bool
    {
        if (! $user->can('organization_subscriptions.update')) {
            return false;
        }

        return $user->hasRole(Role::SuperAdmin->value);
    }
}
