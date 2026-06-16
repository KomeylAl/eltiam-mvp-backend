<?php

namespace App\Domains\Patients\Policies;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ChecksAssignedPatient;

class ClinicalNotePolicy
{
    use ChecksAssignedPatient;

    public function viewAny(User $user, PatientProfile $patient): bool
    {
        return app(PatientPolicy::class)->viewNotes($user, $patient);
    }

    public function create(User $user, PatientProfile $patient): bool
    {
        return app(PatientPolicy::class)->createNotes($user, $patient);
    }

    public function update(User $user, ClinicalNote $note): bool
    {
        if (! $user->can('clinical_notes.update')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        $patient = $note->patientProfile;

        if ($user->isOrganizationAdminOf($patient->organization_id)) {
            return true;
        }

        return (int) $note->therapistProfile?->user_id === (int) $user->id
            && $this->isAssignedToPatient($user, $patient->id);
    }

    public function delete(User $user, ClinicalNote $note): bool
    {
        if (! $user->can('clinical_notes.delete')) {
            return false;
        }

        return $this->update($user, $note);
    }
}
