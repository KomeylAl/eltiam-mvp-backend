<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentSchedule>
 */
class AssessmentScheduleFactory extends Factory
{
    protected $model = AssessmentSchedule::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->numberBetween(6, 20);

        return [
            'organization_id' => Organization::factory(),
            'template_id' => AssessmentTemplate::factory(),
            'title' => sprintf('%02d-%02d', $start, $start + 1),
            'start_hour' => $start,
            'end_hour' => $start + 1,
            'is_active' => true,
        ];
    }
}
