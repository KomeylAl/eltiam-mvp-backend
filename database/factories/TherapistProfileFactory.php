<?php

namespace Database\Factories;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Therapists\Models\TherapistProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TherapistProfile>
 */
class TherapistProfileFactory extends Factory
{
    protected $model = TherapistProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'organization_id' => Organization::factory(),
            'specialization' => fake()->randomElement(['Clinical Psychology', 'Psychiatry', 'Counseling']),
            'license_number' => fake()->unique()->numerify('LIC-######'),
            'biography' => fake()->paragraph(),
            'avatar' => null,
            'is_active' => true,
        ];
    }
}
