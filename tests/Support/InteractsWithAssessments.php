<?php

namespace Tests\Support;

use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Therapists\Models\TherapistProfile;

trait InteractsWithAssessments
{
    protected function createAssessmentTemplate(Organization $organization, ?TherapistProfile $therapist = null): AssessmentTemplate
    {
        $therapist ??= TherapistProfile::withoutOrganizationScope()->create([
            'user_id' => User::factory()->create()->id,
            'organization_id' => $organization->id,
            'specialization' => 'CBT',
            'is_active' => true,
        ]);

        return AssessmentTemplate::withoutOrganizationScope()->create([
            'organization_id' => $organization->id,
            'therapist_profile_id' => $therapist->id,
            'name' => 'Daily Mood Check',
            'description' => 'EMA template for mood tracking',
            'is_active' => true,
            'version' => 1,
        ]);
    }

    protected function createAssessmentQuestion(AssessmentTemplate $template, array $overrides = []): AssessmentQuestion
    {
        return AssessmentQuestion::withoutOrganizationScope()->create(array_merge([
            'organization_id' => $template->organization_id,
            'template_id' => $template->id,
            'title' => 'How are you feeling?',
            'question_type' => QuestionType::SingleChoice,
            'display_order' => 1,
            'is_required' => true,
            'risk_weight' => 1,
            'intervention_trigger_enabled' => false,
        ], $overrides));
    }

    protected function createAssessmentOption(AssessmentQuestion $question, array $overrides = []): AssessmentOption
    {
        return AssessmentOption::withoutOrganizationScope()->create(array_merge([
            'organization_id' => $question->organization_id,
            'question_id' => $question->id,
            'label' => 'Moderate',
            'value' => '3',
            'display_order' => 3,
            'risk_score' => 3,
        ], $overrides));
    }

    protected function createAssessmentSchedule(AssessmentTemplate $template, array $overrides = []): AssessmentSchedule
    {
        return AssessmentSchedule::withoutOrganizationScope()->create(array_merge([
            'organization_id' => $template->organization_id,
            'template_id' => $template->id,
            'title' => '08-10',
            'start_hour' => 8,
            'end_hour' => 10,
            'is_active' => true,
        ], $overrides));
    }
}
