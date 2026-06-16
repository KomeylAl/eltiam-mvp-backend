<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentQuestion>
 */
class AssessmentQuestionFactory extends Factory
{
    protected $model = AssessmentQuestion::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'template_id' => AssessmentTemplate::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->sentence(),
            'question_type' => QuestionType::SingleChoice,
            'display_order' => fake()->numberBetween(0, 10),
            'is_required' => true,
            'risk_weight' => 1,
            'intervention_trigger_enabled' => false,
            'intervention_trigger_threshold' => null,
        ];
    }
}
