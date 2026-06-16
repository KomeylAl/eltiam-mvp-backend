<?php

namespace App\Domains\Therapists\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Concerns\WithoutOrganizationScope;
use App\Shared\Services\AbstractService;

class TherapistAssignmentQueryService extends AbstractService
{
    use WithoutOrganizationScope;

    public function isUserAssignedToPatient(User $user, int $patientProfileId): bool
    {
        $therapistProfile = $this->findTherapistProfileForUser($user);

        if ($therapistProfile === null) {
            return false;
        }

        return $this->hasActiveAssignment($therapistProfile->id, $patientProfileId);
    }

    public function hasActiveAssignment(int $therapistProfileId, int $patientProfileId): bool
    {
        return TherapistPatientAssignment::withoutOrganizationScope()
            ->where('therapist_profile_id', $therapistProfileId)
            ->where('patient_profile_id', $patientProfileId)
            ->whereNull('revoked_at')
            ->exists();
    }

    public function findTherapistProfileForUser(User $user, ?int $organizationId = null): ?TherapistProfile
    {
        return TherapistProfile::withoutOrganizationScope()
            ->when($organizationId !== null, fn ($query) => $query->where('organization_id', $organizationId))
            ->where('user_id', $user->id)
            ->first();
    }
}
