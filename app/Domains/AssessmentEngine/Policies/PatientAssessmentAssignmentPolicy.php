<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Patients\Policies\PatientPolicy;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ChecksAssignedPatient;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class PatientAssessmentAssignmentPolicy
{
    use ChecksAssignedPatient;
    use ManagesOrganizationAccess;

    public function assign(User $user): bool
    {
        return $user->can('assessment_assignments.create');
    }

    public function viewForPatient(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('assessment_assignments.view')) {
            return false;
        }

        return app(PatientPolicy::class)->view($user, $patient);
    }

    public function revoke(User $user, PatientAssessmentAssignment $assignment): bool
    {
        if (! $user->can('assessment_assignments.delete')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($assignment->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && (int) $assignment->template?->therapistProfile?->user_id === (int) $user->id
            && $this->isAssignedToPatient($user, $assignment->patient_profile_id);
    }
}
