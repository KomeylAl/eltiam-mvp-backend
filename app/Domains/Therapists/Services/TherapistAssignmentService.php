<?php

namespace App\Domains\Therapists\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Services\AbstractService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class TherapistAssignmentService extends AbstractService
{
    public function assign(
        PatientProfile $patient,
        TherapistProfile $therapist,
        User $assignedBy,
    ): TherapistPatientAssignment {
        return $this->transaction(function () use ($patient, $therapist, $assignedBy): TherapistPatientAssignment {
            if ($patient->organization_id !== $therapist->organization_id) {
                throw ValidationException::withMessages([
                    'therapist_id' => ['Therapist and patient must belong to the same organization.'],
                ]);
            }

            $existing = TherapistPatientAssignment::withoutOrganizationScope()
                ->where('therapist_profile_id', $therapist->id)
                ->where('patient_profile_id', $patient->id)
                ->whereNull('revoked_at')
                ->first();

            if ($existing !== null) {
                throw ValidationException::withMessages([
                    'therapist_id' => ['Therapist is already assigned to this patient.'],
                ]);
            }

            $assignment = TherapistPatientAssignment::query()->create([
                'therapist_profile_id' => $therapist->id,
                'patient_profile_id' => $patient->id,
                'organization_id' => $patient->organization_id,
                'assigned_by' => $assignedBy->id,
                'assigned_at' => now(),
            ]);

            $this->syncPrimaryTherapist($patient);

            return $assignment->load(['therapistProfile.user', 'patientProfile.user', 'assignedBy']);
        });
    }

    public function revoke(PatientProfile $patient, TherapistProfile $therapist): void
    {
        $assignment = TherapistPatientAssignment::query()
            ->where('therapist_profile_id', $therapist->id)
            ->where('patient_profile_id', $patient->id)
            ->whereNull('revoked_at')
            ->first();

        if ($assignment === null) {
            abort(404, 'Assignment not found.');
        }

        $assignment->update(['revoked_at' => now()]);

        $this->syncPrimaryTherapist($patient->fresh());
    }

    /**
     * @return Collection<int, TherapistProfile>
     */
    public function listTherapistsForPatient(PatientProfile $patient): Collection
    {
        return $patient->therapists()->with('user')->get();
    }

    public function syncPrimaryTherapist(PatientProfile $patient): void
    {
        $primaryTherapistId = TherapistPatientAssignment::query()
            ->where('patient_profile_id', $patient->id)
            ->whereNull('revoked_at')
            ->latest('assigned_at')
            ->value('therapist_profile_id');

        if ((int) $patient->therapist_id !== (int) $primaryTherapistId) {
            $patient->update(['therapist_id' => $primaryTherapistId]);
        }
    }
}
