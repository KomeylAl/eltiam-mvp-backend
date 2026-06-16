<?php

namespace Database\Factories;

use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\PatientProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientAssessmentAssignment>
 */
class PatientAssessmentAssignmentFactory extends Factory
{
    protected $model = PatientAssessmentAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'patient_profile_id' => PatientProfile::factory(),
            'template_id' => AssessmentTemplate::factory(),
            'assigned_by' => User::factory(),
            'assigned_at' => now(),
            'is_active' => true,
        ];
    }
}
