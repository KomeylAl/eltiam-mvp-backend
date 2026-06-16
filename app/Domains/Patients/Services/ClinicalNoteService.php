<?php

namespace App\Domains\Patients\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Services\TherapistAssignmentQueryService;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClinicalNoteService extends AbstractService
{
    public function __construct(
        private TherapistAssignmentQueryService $assignmentQueryService,
    ) {}

    public function paginateForPatient(PatientProfile $patient, int $perPage): LengthAwarePaginator
    {
        return $patient->clinicalNotes()
            ->with(['therapistProfile.user'])
            ->latest()
            ->paginate($perPage);
    }

    public function create(PatientProfile $patient, User $author, string $note): ClinicalNote
    {
        $therapistProfile = $this->assignmentQueryService->findTherapistProfileForUser(
            $author,
            $patient->organization_id,
        );

        if ($therapistProfile === null) {
            abort(403, 'Only therapists can create clinical notes.');
        }

        return ClinicalNote::query()->create([
            'patient_profile_id' => $patient->id,
            'therapist_profile_id' => $therapistProfile->id,
            'organization_id' => $patient->organization_id,
            'note' => $note,
        ])->load(['therapistProfile.user']);
    }

    public function update(ClinicalNote $note, string $content): ClinicalNote
    {
        $note->update(['note' => $content]);

        return $note->fresh(['therapistProfile.user', 'patientProfile.user']);
    }

    public function delete(ClinicalNote $note): void
    {
        $note->delete();
    }
}
