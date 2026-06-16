<?php

namespace Database\Factories;

use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Patients\Models\PatientProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmergencyContact>
 */
class EmergencyContactFactory extends Factory
{
    protected $model = EmergencyContact::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_profile_id' => PatientProfile::factory(),
            'organization_id' => Organization::factory(),
            'full_name' => fake()->name(),
            'relationship' => fake()->randomElement(['spouse', 'parent', 'sibling', 'friend']),
            'phone' => fake()->numerify('+1##########'),
            'priority' => fake()->numberBetween(1, 3),
        ];
    }
}
