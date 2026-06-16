<?php

namespace App\Domains\Patients\Services;

use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EmergencyContactService extends AbstractService
{
    public function paginateForPatient(PatientProfile $patient, int $perPage): LengthAwarePaginator
    {
        return $patient->emergencyContacts()
            ->orderBy('priority')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(PatientProfile $patient, array $attributes): EmergencyContact
    {
        return EmergencyContact::query()->create([
            'patient_profile_id' => $patient->id,
            'organization_id' => $patient->organization_id,
            'full_name' => $attributes['full_name'],
            'relationship' => $attributes['relationship'],
            'phone' => $attributes['phone'],
            'priority' => $attributes['priority'] ?? 1,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(EmergencyContact $contact, array $attributes): EmergencyContact
    {
        $contact->update(array_filter([
            'full_name' => $attributes['full_name'] ?? null,
            'relationship' => $attributes['relationship'] ?? null,
            'phone' => $attributes['phone'] ?? null,
            'priority' => $attributes['priority'] ?? null,
        ], fn (mixed $value): bool => $value !== null));

        return $contact->fresh();
    }

    public function delete(EmergencyContact $contact): void
    {
        $contact->delete();
    }
}
