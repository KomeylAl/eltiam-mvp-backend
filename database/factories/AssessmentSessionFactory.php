<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Data\CompletionStatus;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\PatientProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentSession>
 */
class AssessmentSessionFactory extends Factory
{
    protected $model = AssessmentSession::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'patient_profile_id' => PatientProfile::factory(),
            'template_id' => AssessmentTemplate::factory(),
            'session_date' => now()->toDateString(),
            'completion_status' => CompletionStatus::Pending,
            'total_risk_score' => 0,
        ];
    }
}
