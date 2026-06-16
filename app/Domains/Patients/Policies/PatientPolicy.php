<?php

namespace App\Domains\Patients\Policies;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ChecksAssignedPatient;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class PatientPolicy
{
    use ChecksAssignedPatient;
    use ManagesOrganizationAccess;

    public function viewAny(User $user): bool
    {
        return $user->can('patients.view');
    }

    public function view(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('patients.view')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ((int) $patient->user_id === (int) $user->id) {
            return true;
        }

        if ($user->isOrganizationAdminOf($patient->organization_id)) {
            return true;
        }

        if ($user->hasRole(Role::Therapist->value)) {
            return $this->isAssignedToPatient($user, $patient->id);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->can('patients.create');
    }

    public function update(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('patients.update')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ((int) $patient->user_id === (int) $user->id) {
            return false;
        }

        if ($user->isOrganizationAdminOf($patient->organization_id)) {
            return true;
        }

        if ($user->hasRole(Role::Therapist->value)) {
            return $this->isAssignedToPatient($user, $patient->id);
        }

        return false;
    }

    public function delete(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('patients.delete')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->isOrganizationAdminOf($patient->organization_id);
    }

    public function assignTherapist(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('therapists.assign_patients')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        return $user->isOrganizationAdminOf($patient->organization_id);
    }

    public function viewTimeline(User $user, PatientProfile $patient): bool
    {
        return $this->view($user, $patient);
    }

    public function viewNotes(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('clinical_notes.view')) {
            return false;
        }

        return $this->canManageClinicalDataForPatient($user, $patient);
    }

    public function createNotes(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('clinical_notes.create')) {
            return false;
        }

        return $this->canManageClinicalDataForPatient($user, $patient);
    }

    public function viewContacts(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('emergency_contacts.view')) {
            return false;
        }

        return $this->canManageContactsForPatient($user, $patient);
    }

    public function createContacts(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('emergency_contacts.create')) {
            return false;
        }

        return $this->canManageContactsForPatient($user, $patient);
    }

    public function updateContacts(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('emergency_contacts.update')) {
            return false;
        }

        return $this->canManageContactsForPatient($user, $patient);
    }

    public function deleteContacts(User $user, PatientProfile $patient): bool
    {
        if (! $user->can('emergency_contacts.delete')) {
            return false;
        }

        return $this->canManageContactsForPatient($user, $patient);
    }

    private function canManageClinicalDataForPatient(User $user, PatientProfile $patient): bool
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($patient->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && $this->isAssignedToPatient($user, $patient->id);
    }

    private function canManageContactsForPatient(User $user, PatientProfile $patient): bool
    {
        if ((int) $patient->user_id === (int) $user->id) {
            return true;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($patient->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && $this->isAssignedToPatient($user, $patient->id);
    }
}
