<?php

namespace Database\Factories;

use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClinicalNote>
 */
class ClinicalNoteFactory extends Factory
{
    protected $model = ClinicalNote::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_profile_id' => PatientProfile::factory(),
            'therapist_profile_id' => TherapistProfile::factory(),
            'organization_id' => Organization::factory(),
            'note' => fake()->paragraphs(2, true),
        ];
    }
}
