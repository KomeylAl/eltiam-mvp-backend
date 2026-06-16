<?php

use App\Domains\AssessmentEngine\Data\CompletionStatus;
use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Shared\Enums\Role;
use Laravel\Sanctum\Sanctum;
use Tests\Support\InteractsWithAssessments;
use Tests\Support\InteractsWithClinicalPeople;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(
    InteractsWithIdentityAccess::class,
    InteractsWithOrganizations::class,
    InteractsWithClinicalPeople::class,
    InteractsWithAssessments::class,
);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('creates and manages assessment templates', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = User::factory()->create();
    OrganizationMember::query()->create([
        'organization_id' => $organization->id,
        'user_id' => $therapistUser->id,
        'role_in_organization' => Role::Therapist->value,
        'joined_at' => now(),
    ]);
    $this->syncOrganizationRoles($therapistUser);
    $therapist = $this->createTherapistProfile($organization, $therapistUser);

    Sanctum::actingAs($therapistUser);

    $create = $this->withOrganizationHeader($organization)->postJson('/api/v1/assessments/templates', [
        'name' => 'Morning Check-in',
        'description' => 'Daily morning assessment',
    ]);

    $create->assertCreated()->assertJsonPath('data.name', 'Morning Check-in');

    $templateId = $create->json('data.id');

    $this->withOrganizationHeader($organization)->putJson("/api/v1/assessments/templates/{$templateId}", [
        'name' => 'Updated Morning Check-in',
    ])->assertOk()->assertJsonPath('data.name', 'Updated Morning Check-in');

    $this->withOrganizationHeader($organization)->getJson('/api/v1/assessments/templates')
        ->assertOk()
        ->assertJsonPath('meta.total', 1);

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/assessments/templates/{$templateId}")
        ->assertOk();
});

it('manages questions options and schedules for a template', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = $this->actingAsTherapistUser($organization);
    $therapist = $this->createTherapistProfile($organization, $therapistUser);
    $template = $this->createAssessmentTemplate($organization, $therapist);

    Sanctum::actingAs($therapistUser);

    $questionResponse = $this->withOrganizationHeader($organization)->postJson("/api/v1/assessments/templates/{$template->id}/questions", [
        'title' => 'Stress level',
        'question_type' => QuestionType::SingleChoice->value,
        'intervention_trigger_enabled' => true,
        'intervention_trigger_threshold' => 4,
    ])->assertCreated();

    $questionId = $questionResponse->json('data.id');

    $optionResponse = $this->withOrganizationHeader($organization)->postJson("/api/v1/questions/{$questionId}/options", [
        'label' => 'High',
        'value' => '5',
        'risk_score' => 5,
    ])->assertCreated();

    $optionId = $optionResponse->json('data.id');

    $this->withOrganizationHeader($organization)->putJson("/api/v1/options/{$optionId}", [
        'risk_score' => 4,
    ])->assertOk()->assertJsonPath('data.risk_score', 4);

    $scheduleResponse = $this->withOrganizationHeader($organization)->postJson("/api/v1/templates/{$template->id}/schedules", [
        'title' => '11-12',
        'start_hour' => 11,
        'end_hour' => 12,
    ])->assertCreated();

    $scheduleId = $scheduleResponse->json('data.id');

    $this->withOrganizationHeader($organization)->putJson("/api/v1/schedules/{$scheduleId}", [
        'title' => '11-13',
        'end_hour' => 13,
    ])->assertOk()->assertJsonPath('data.end_hour', 13);
});

it('assigns template to patient and lists patient assessments', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = User::factory()->create();
    OrganizationMember::query()->create([
        'organization_id' => $organization->id,
        'user_id' => $therapistUser->id,
        'role_in_organization' => Role::Therapist->value,
        'joined_at' => now(),
    ]);
    $this->syncOrganizationRoles($therapistUser);
    $therapist = $this->createTherapistProfile($organization, $therapistUser);
    $patient = $this->createPatientProfile($organization);
    $template = $this->createAssessmentTemplate($organization, $therapist);

    TherapistPatientAssignment::withoutOrganizationScope()->create([
        'therapist_profile_id' => $therapist->id,
        'patient_profile_id' => $patient->id,
        'organization_id' => $organization->id,
        'assigned_by' => $owner->id,
        'assigned_at' => now(),
    ]);

    Sanctum::actingAs($therapistUser);

    $assign = $this->withOrganizationHeader($organization)->postJson('/api/v1/assessments/assign', [
        'patient_profile_id' => $patient->id,
        'template_id' => $template->id,
    ])->assertCreated();

    $assignmentId = $assign->json('data.id');

    $this->withOrganizationHeader($organization)->getJson("/api/v1/patients/{$patient->id}/assessments")
        ->assertOk()
        ->assertJsonPath('meta.total', 1);

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/assessments/assignments/{$assignmentId}")
        ->assertOk();
});

it('submits assessment session and calculates risk score', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapist = $this->createTherapistProfile($organization);
    $patientUser = User::factory()->create();
    OrganizationMember::query()->create([
        'organization_id' => $organization->id,
        'user_id' => $patientUser->id,
        'role_in_organization' => Role::Patient->value,
        'joined_at' => now(),
    ]);
    $this->syncOrganizationRoles($patientUser);
    $patient = $this->createPatientProfile($organization, $patientUser);

    $template = $this->createAssessmentTemplate($organization, $therapist);
    $question = $this->createAssessmentQuestion($template);
    $lowOption = $this->createAssessmentOption($question, ['label' => 'Low', 'value' => '1', 'risk_score' => 1, 'display_order' => 1]);
    $highOption = $this->createAssessmentOption($question, ['label' => 'High', 'value' => '5', 'risk_score' => 5, 'display_order' => 2]);
    $schedule = $this->createAssessmentSchedule($template);

    $assignment = PatientAssessmentAssignment::withoutOrganizationScope()->create([
        'organization_id' => $organization->id,
        'patient_profile_id' => $patient->id,
        'template_id' => $template->id,
        'assigned_by' => $owner->id,
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    Sanctum::actingAs($patientUser);

    $this->withOrganizationHeader($organization)->getJson('/api/v1/mobile/assessments/current')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $submit = $this->withOrganizationHeader($organization)->postJson('/api/v1/mobile/assessments/submit', [
        'assignment_id' => $assignment->id,
        'template_id' => $template->id,
        'schedule_id' => $schedule->id,
        'session_date' => now()->toDateString(),
        'answers' => [
            ['question_id' => $question->id, 'option_id' => $highOption->id],
        ],
    ]);

    $submit->assertCreated()
        ->assertJsonPath('data.completion_status', CompletionStatus::Completed->value)
        ->assertJsonPath('data.total_risk_score', 5);

    expect(AssessmentSession::withoutOrganizationScope()->count())->toBe(1);
});

it('forbids therapist from assigning template to unassigned patient', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = $this->actingAsTherapistUser($organization);
    $therapist = $this->createTherapistProfile($organization, $therapistUser);
    $patient = $this->createPatientProfile($organization);
    $template = $this->createAssessmentTemplate($organization, $therapist);

    $this->withOrganizationHeader($organization)->postJson('/api/v1/assessments/assign', [
        'patient_profile_id' => $patient->id,
        'template_id' => $template->id,
    ])->assertForbidden();
});

it('forbids patient from creating assessment templates', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $patientUser = User::factory()->create();
    OrganizationMember::query()->create([
        'organization_id' => $organization->id,
        'user_id' => $patientUser->id,
        'role_in_organization' => Role::Patient->value,
        'joined_at' => now(),
    ]);
    $this->syncOrganizationRoles($patientUser);
    Sanctum::actingAs($patientUser);

    $this->withOrganizationHeader($organization)->postJson('/api/v1/assessments/templates', [
        'name' => 'Blocked Template',
    ])->assertForbidden();
});

it('isolates assessment templates by organization tenant scope', function (): void {
    $owner = User::factory()->create();
    $organizationA = $this->createOrganizationForUser($owner);
    $organizationB = $this->createOrganizationForUser($owner, [
        'name' => 'Org B Assessments',
        'slug' => 'org-b-assess-'.fake()->unique()->numerify('####'),
    ]);

    $therapistA = $this->createTherapistProfile($organizationA);
    $templateA = $this->createAssessmentTemplate($organizationA, $therapistA);
    $this->createAssessmentTemplate($organizationB, $this->createTherapistProfile($organizationB));

    $this->actingAsOrganizationAdmin($organizationA);

    $response = $this->withOrganizationHeader($organizationA)->getJson('/api/v1/assessments/templates');

    $response->assertOk();
    expect(collect($response->json('data'))->pluck('id')->all())->toBe([$templateA->id]);
});

it('allows organization admin to view organization assessment templates', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapist = $this->createTherapistProfile($organization);
    $this->createAssessmentTemplate($organization, $therapist);

    $this->actingAsOrganizationAdmin($organization);

    $this->withOrganizationHeader($organization)->getJson('/api/v1/assessments/templates')
        ->assertOk()
        ->assertJsonPath('meta.total', 1);
});

it('forbids patient from updating another therapists template via questions', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapist = $this->createTherapistProfile($organization);
    $template = $this->createAssessmentTemplate($organization, $therapist);
    $question = $this->createAssessmentQuestion($template);

    $patientUser = User::factory()->create();
    OrganizationMember::query()->create([
        'organization_id' => $organization->id,
        'user_id' => $patientUser->id,
        'role_in_organization' => Role::Patient->value,
        'joined_at' => now(),
    ]);
    $this->syncOrganizationRoles($patientUser);
    Sanctum::actingAs($patientUser);

    $this->withOrganizationHeader($organization)->putJson("/api/v1/questions/{$question->id}", [
        'title' => 'Hacked',
    ])->assertForbidden();
});
