<?php

namespace App\Shared\Policies\Concerns;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Therapists\Services\TherapistAssignmentQueryService;

trait ChecksAssignedPatient
{
    protected function isAssignedToPatient(User $user, int $patientProfileId): bool
    {
        return app(TherapistAssignmentQueryService::class)
            ->isUserAssignedToPatient($user, $patientProfileId);
    }
}
