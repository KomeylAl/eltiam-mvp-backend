<?php

namespace Database\Factories;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Domains\Therapists\Models\TherapistProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TherapistPatientAssignment>
 */
class TherapistPatientAssignmentFactory extends Factory
{
    protected $model = TherapistPatientAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'therapist_profile_id' => TherapistProfile::factory(),
            'patient_profile_id' => PatientProfile::factory(),
            'organization_id' => Organization::factory(),
            'assigned_by' => User::factory(),
            'assigned_at' => now(),
            'revoked_at' => null,
        ];
    }
}
