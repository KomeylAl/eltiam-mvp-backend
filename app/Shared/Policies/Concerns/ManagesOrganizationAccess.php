<?php

namespace App\Shared\Policies\Concerns;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Shared\Enums\Role;

trait ManagesOrganizationAccess
{
    protected function userCanManageOrganization(User $user, Organization $organization): bool
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->isOrganizationAdminOf($organization->id);
    }

    protected function userCanAccessOrganization(User $user, Organization $organization): bool
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->belongsToOrganization($organization->id);
    }
}
