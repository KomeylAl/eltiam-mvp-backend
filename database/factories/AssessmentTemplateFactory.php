<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Therapists\Models\TherapistProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentTemplate>
 */
class AssessmentTemplateFactory extends Factory
{
    protected $model = AssessmentTemplate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'therapist_profile_id' => TherapistProfile::factory(),
            'version' => 1,
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
