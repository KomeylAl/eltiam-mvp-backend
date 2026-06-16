<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Domains\Therapists\Services\TherapistAssignmentService;
use App\Shared\Enums\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\Support\InteractsWithClinicalPeople;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class, InteractsWithClinicalPeople::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('allows assigned therapist to update patient profile', function (): void {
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

    TherapistPatientAssignment::withoutOrganizationScope()->create([
        'therapist_profile_id' => $therapist->id,
        'patient_profile_id' => $patient->id,
        'organization_id' => $organization->id,
        'assigned_by' => $owner->id,
        'assigned_at' => now(),
    ]);

    Sanctum::actingAs($therapistUser);

    $this->withOrganizationHeader($organization)->putJson("/api/v1/patients/{$patient->id}", [
        'emergency_status' => 'stable',
    ])->assertOk();
});

it('forbids therapist from updating unassigned patient', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = $this->actingAsTherapistUser($organization);
    $this->createTherapistProfile($organization, $therapistUser);
    $patient = $this->createPatientProfile($organization);

    $this->withOrganizationHeader($organization)->putJson("/api/v1/patients/{$patient->id}", [
        'emergency_status' => 'stable',
    ])->assertForbidden();
});

it('allows patient to manage own emergency contacts via self-service routes', function (): void {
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
    $this->createPatientProfile($organization, $patientUser);

    Sanctum::actingAs($patientUser);

    $create = $this->withOrganizationHeader($organization)->postJson('/api/v1/me/emergency-contacts', [
        'full_name' => 'Self Contact',
        'relationship' => 'parent',
        'phone' => '+15550003333',
        'priority' => 1,
    ]);

    $create->assertCreated()->assertJsonPath('data.full_name', 'Self Contact');

    $contact = EmergencyContact::withoutOrganizationScope()->where('full_name', 'Self Contact')->first();

    $this->withOrganizationHeader($organization)->putJson("/api/v1/me/emergency-contacts/{$contact->id}", [
        'phone' => '+15550004444',
    ])->assertOk()->assertJsonPath('data.phone', '+15550004444');

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/me/emergency-contacts/{$contact->id}")
        ->assertOk();
});

it('syncs primary therapist to most recent active assignment', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $patient = $this->createPatientProfile($organization);
    $therapistA = $this->createTherapistProfile($organization);
    $therapistB = $this->createTherapistProfile($organization);

    /** @var TherapistAssignmentService $service */
    $service = app(TherapistAssignmentService::class);

    TherapistPatientAssignment::withoutOrganizationScope()->create([
        'therapist_profile_id' => $therapistA->id,
        'patient_profile_id' => $patient->id,
        'organization_id' => $organization->id,
        'assigned_by' => $owner->id,
        'assigned_at' => now()->subDay(),
    ]);
    $patient->update(['therapist_id' => $therapistA->id]);

    $service->assign($patient->fresh(), $therapistB, $owner);

    expect($patient->fresh()->therapist_id)->toBe($therapistB->id);

    $service->revoke($patient->fresh(), $therapistB);

    expect($patient->fresh()->therapist_id)->toBe($therapistA->id);
});

it('paginates clinical notes, emergency contacts, and timeline', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);
    $patient = $this->createPatientProfile($organization);

    for ($i = 0; $i < 3; $i++) {
        $this->withOrganizationHeader($organization)->postJson("/api/v1/patients/{$patient->id}/contacts", [
            'full_name' => "Contact {$i}",
            'relationship' => 'friend',
            'phone' => "+1555000{$i}000",
            'priority' => $i + 1,
        ])->assertCreated();
    }

    $contacts = $this->withOrganizationHeader($organization)->getJson("/api/v1/patients/{$patient->id}/contacts?per_page=2");
    $contacts->assertOk()
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.total', 3)
        ->assertJsonCount(2, 'data');

    $timeline = $this->withOrganizationHeader($organization)->getJson("/api/v1/patients/{$patient->id}/timeline?per_page=2");
    $timeline->assertOk()
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonStructure(['meta' => ['current_page', 'last_page', 'per_page', 'total']]);
});

it('uploads therapist avatar file', function (): void {
    Storage::fake('public');

    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);
    $therapist = $this->createTherapistProfile($organization);

    $file = UploadedFile::fake()->image('avatar.jpg');

    $response = $this->withOrganizationHeader($organization)->postJson("/api/v1/therapists/{$therapist->id}/avatar", [
        'avatar' => $file,
    ]);

    $response->assertOk()->assertJsonStructure(['data' => ['avatar']]);
    expect($response->json('data.avatar'))->not->toBeNull();

    $therapist->refresh();
    expect($therapist->avatar)->not->toBeNull();
    Storage::disk('public')->assertExists($therapist->avatar);
});

it('allows therapist to upload own avatar', function (): void {
    Storage::fake('public');

    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $therapistUser = $this->actingAsTherapistUser($organization);
    $therapist = $this->createTherapistProfile($organization, $therapistUser);

    $file = UploadedFile::fake()->image('avatar.png');

    $this->withOrganizationHeader($organization)->postJson("/api/v1/therapists/{$therapist->id}/avatar", [
        'avatar' => $file,
    ])->assertOk();
});

it('forbids patient from uploading therapist avatar', function (): void {
    Storage::fake('public');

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

    $therapist = $this->createTherapistProfile($organization);
    $file = UploadedFile::fake()->image('avatar.jpg');

    $this->withOrganizationHeader($organization)->postJson("/api/v1/therapists/{$therapist->id}/avatar", [
        'avatar' => $file,
    ])->assertForbidden();
});

it('prevents patient from updating another patients contact via self-service', function (): void {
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
    $this->createPatientProfile($organization, $patientUser);
    $otherPatient = $this->createPatientProfile($organization);

    $contact = EmergencyContact::withoutOrganizationScope()->create([
        'patient_profile_id' => $otherPatient->id,
        'organization_id' => $organization->id,
        'full_name' => 'Other Contact',
        'relationship' => 'friend',
        'phone' => '+15559998888',
        'priority' => 1,
    ]);

    Sanctum::actingAs($patientUser);

    $this->withOrganizationHeader($organization)->putJson("/api/v1/me/emergency-contacts/{$contact->id}", [
        'phone' => '+15551112222',
    ])->assertForbidden();
});
