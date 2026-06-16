<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Patients\Policies\PatientPolicy;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ChecksAssignedPatient;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class AssessmentSessionPolicy
{
    use ChecksAssignedPatient;
    use ManagesOrganizationAccess;

    public function viewForPatient(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('assessment_sessions.view')) {
            return false;
        }

        return app(PatientPolicy::class)->view($user, $patient);
    }

    public function submit(User $user): bool
    {
        return $user->hasRole(Role::Patient->value)
            && $user->can('assessment_sessions.submit');
    }

    public function view(User $user, AssessmentSession $session): bool
    {
        if (! $user->can('assessment_sessions.view')) {
            return false;
        }

        $patient = $session->patientProfile;

        if ((int) $patient?->user_id === (int) $user->id) {
            return true;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($session->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && $this->isAssignedToPatient($user, $session->patient_profile_id);
    }
}
