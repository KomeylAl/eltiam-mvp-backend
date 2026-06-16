<?php

namespace App\Domains\Patients\Policies;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Enums\Role;

class EmergencyContactPolicy
{
    public function viewAny(User $user, PatientProfile $patient): bool
    {
        return app(PatientPolicy::class)->viewContacts($user, $patient);
    }

    public function create(User $user, PatientProfile $patient): bool
    {
        return app(PatientPolicy::class)->createContacts($user, $patient);
    }

    public function update(User $user, EmergencyContact $contact): bool
    {
        if (! $user->can('emergency_contacts.update')) {
            return false;
        }

        if ($this->ownsContact($user, $contact)) {
            return true;
        }

        return app(PatientPolicy::class)->updateContacts($user, $contact->patientProfile);
    }

    public function delete(User $user, EmergencyContact $contact): bool
    {
        if (! $user->can('emergency_contacts.delete')) {
            return false;
        }

        if ($this->ownsContact($user, $contact)) {
            return true;
        }

        return app(PatientPolicy::class)->deleteContacts($user, $contact->patientProfile);
    }

    public function manageOwn(User $user): bool
    {
        return $user->hasRole(Role::Patient->value)
            && $user->can('emergency_contacts.view');
    }

    public function createOwn(User $user): bool
    {
        return $user->hasRole(Role::Patient->value)
            && $user->can('emergency_contacts.create');
    }

    public function updateOwn(User $user, EmergencyContact $contact): bool
    {
        return $user->can('emergency_contacts.update')
            && $this->ownsContact($user, $contact);
    }

    public function deleteOwn(User $user, EmergencyContact $contact): bool
    {
        return $user->can('emergency_contacts.delete')
            && $this->ownsContact($user, $contact);
    }

    private function ownsContact(User $user, EmergencyContact $contact): bool
    {
        return (int) $contact->patientProfile?->user_id === (int) $user->id;
    }
}
