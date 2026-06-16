<?php

namespace Database\Factories;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Data\EmergencyStatus;
use App\Domains\Patients\Data\Gender;
use App\Domains\Patients\Models\PatientProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientProfile>
 */
class PatientProfileFactory extends Factory
{
    protected $model = PatientProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'organization_id' => Organization::factory(),
            'therapist_id' => null,
            'national_id' => fake()->optional()->numerify('ID-########'),
            'birth_date' => fake()->date(),
            'gender' => fake()->randomElement(Gender::cases()),
            'emergency_status' => EmergencyStatus::Stable,
            'onboarding_completed' => false,
        ];
    }
}
