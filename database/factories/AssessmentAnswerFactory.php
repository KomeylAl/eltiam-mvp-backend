<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Models\AssessmentAnswer;
use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentAnswer>
 */
class AssessmentAnswerFactory extends Factory
{
    protected $model = AssessmentAnswer::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'session_id' => AssessmentSession::factory(),
            'question_id' => AssessmentQuestion::factory(),
            'option_id' => AssessmentOption::factory(),
            'risk_score' => fake()->numberBetween(0, 5),
        ];
    }
}
