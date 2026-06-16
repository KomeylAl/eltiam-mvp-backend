<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentOption>
 */
class AssessmentOptionFactory extends Factory
{
    protected $model = AssessmentOption::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'question_id' => AssessmentQuestion::factory(),
            'label' => fake()->word(),
            'value' => (string) fake()->numberBetween(1, 5),
            'display_order' => fake()->numberBetween(0, 10),
            'risk_score' => fake()->numberBetween(0, 5),
        ];
    }
}
