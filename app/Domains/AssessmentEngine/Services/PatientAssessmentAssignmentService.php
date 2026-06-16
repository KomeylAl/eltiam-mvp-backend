<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Services\TherapistAssignmentQueryService;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class PatientAssessmentAssignmentService extends AbstractService
{
    public function __construct(
        private TherapistAssignmentQueryService $assignmentQueryService,
    ) {}

    public function assign(
        PatientProfile $patient,
        AssessmentTemplate $template,
        User $assignedBy,
    ): PatientAssessmentAssignment {
        if ($patient->organization_id !== $template->organization_id) {
            throw ValidationException::withMessages([
                'template_id' => ['Template and patient must belong to the same organization.'],
            ]);
        }

        if (! $template->is_active) {
            throw ValidationException::withMessages([
                'template_id' => ['Cannot assign an inactive template.'],
            ]);
        }

        $existing = PatientAssessmentAssignment::query()
            ->where('patient_profile_id', $patient->id)
            ->where('template_id', $template->id)
            ->where('is_active', true)
            ->first();

        if ($existing !== null) {
            throw ValidationException::withMessages([
                'template_id' => ['Patient already has an active assignment for this template.'],
            ]);
        }

        return PatientAssessmentAssignment::query()->create([
            'organization_id' => $patient->organization_id,
            'patient_profile_id' => $patient->id,
            'template_id' => $template->id,
            'assigned_by' => $assignedBy->id,
            'assigned_at' => now(),
            'is_active' => true,
        ])->load(['template', 'patientProfile.user', 'assignedBy']);
    }

    public function paginateForPatient(PatientProfile $patient, int $perPage): LengthAwarePaginator
    {
        return PatientAssessmentAssignment::query()
            ->with(['template.therapistProfile.user', 'assignedBy'])
            ->where('patient_profile_id', $patient->id)
            ->latest('assigned_at')
            ->paginate($perPage);
    }

    public function revoke(PatientAssessmentAssignment $assignment): void
    {
        $assignment->update(['is_active' => false]);
    }

    public function ensureTherapistCanAssign(User $user, PatientProfile $patient): void
    {
        if (! $this->assignmentQueryService->isUserAssignedToPatient($user, $patient->id)) {
            abort(403, 'Therapist is not assigned to this patient.');
        }
    }
}
