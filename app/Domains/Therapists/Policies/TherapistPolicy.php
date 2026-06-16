<?php

namespace App\Domains\Therapists\Policies;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class TherapistPolicy
{
    use ManagesOrganizationAccess;

    public function viewAny(User $user): bool
    {
        return $user->can('therapists.view');
    }

    public function view(User $user, TherapistProfile $therapist): bool
    {
        if (! $user->can('therapists.view')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->hasRole(Role::OrganizationAdmin->value)) {
            return $user->belongsToOrganization($therapist->organization_id);
        }

        return (int) $therapist->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('therapists.create');
    }

    public function update(User $user, TherapistProfile $therapist): bool
    {
        if (! $user->can('therapists.update')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->isOrganizationAdminOf($therapist->organization_id);
    }

    public function delete(User $user, TherapistProfile $therapist): bool
    {
        if (! $user->can('therapists.delete')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->isOrganizationAdminOf($therapist->organization_id);
    }

    public function uploadAvatar(User $user, TherapistProfile $therapist): bool
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ((int) $therapist->user_id === (int) $user->id) {
            return true;
        }

        return $user->can('therapists.update')
            && $user->isOrganizationAdminOf($therapist->organization_id);
    }

    public function viewPatients(User $user, TherapistProfile $therapist): bool
    {
        if (! $user->can('patients.view')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($therapist->organization_id)) {
            return true;
        }

        return (int) $therapist->user_id === (int) $user->id;
    }
}
