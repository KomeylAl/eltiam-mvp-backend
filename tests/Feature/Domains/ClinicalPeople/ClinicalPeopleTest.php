<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Enums\Role;
use Tests\Support\InteractsWithClinicalPeople;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class, InteractsWithClinicalPeople::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('creates a therapist with user and profile', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $admin = $this->actingAsOrganizationAdmin($organization);

    $response = $this->withOrganizationHeader($organization)->postJson('/api/v1/therapists', [
        'first_name' => 'Alice',
        'last_name' => 'Therapist',
        'email' => 'alice.therapist@eltiam.test',
        'phone' => '+15551112222',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'organization_id' => $organization->id,
        'specialization' => 'CBT',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.specialization', 'CBT')
        ->assertJsonPath('data.user.email', 'alice.therapist@eltiam.test');

    expect(TherapistProfile::withoutOrganizationScope()->where('organization_id', $organization->id)->count())->toBe(1);
});

it('updates a therapist profile', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);
    $therapist = $this->createTherapistProfile($organization);

    $response = $this->withOrganizationHeader($organization)->putJson("/api/v1/therapists/{$therapist->id}", [
        'specialization' => 'Trauma Therapy',
        'biography' => 'Experienced clinician',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.specialization', 'Trauma Therapy');
});

it('creates a patient with user and profile', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);

    $response = $this->withOrganizationHeader($organization)->postJson('/api/v1/patients', [
        'first_name' => 'John',
        'last_name' => 'Patient',
        'email' => 'john.patient@eltiam.test',
        'phone' => '+15553334444',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'organization_id' => $organization->id,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.user.email', 'john.patient@eltiam.test');

    $patient = PatientProfile::withoutOrganizationScope()->where('organization_id', $organization->id)->first();
    expect($patient)->not->toBeNull()
        ->and($patient->user->hasRole(Role::Patient->value))->toBeTrue();
});

it('allows a patient to login', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);

    $this->withOrganizationHeader($organization)->postJson('/api/v1/patients', [
        'first_name' => 'Login',
        'last_name' => 'Patient',
        'email' => 'login.patient@eltiam.test',
        'phone' => '+15556667777',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'organization_id' => $organization->id,
    ])->assertCreated();

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'login.patient@eltiam.test',
        'password' => 'password123',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['token', 'user', 'roles', 'permissions']]);
});

it('assigns and removes a therapist from a patient', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);
    $therapist = $this->createTherapistProfile($organization);
    $patient = $this->createPatientProfile($organization);

    OrganizationMember::query()->firstOrCreate([
        'organization_id' => $organization->id,
        'user_id' => $therapist->user_id,
    ], [
        'role_in_organization' => Role::Therapist->value,
        'joined_at' => now(),
    ]);

    $assignResponse = $this->withOrganizationHeader($organization)->postJson("/api/v1/patients/{$patient->id}/assign-therapist", [
        'therapist_id' => $therapist->id,
    ]);

    $assignResponse->assertCreated()->assertJsonPath('success', true);

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/patients/{$patient->id}/assign-therapist/{$therapist->id}")
        ->assertOk();
});

it('forbids therapist from creating therapists', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsTherapistUser($organization);

    $this->withOrganizationHeader($organization)->postJson('/api/v1/therapists', [
        'first_name' => 'Blocked',
        'last_name' => 'Therapist',
        'email' => 'blocked@eltiam.test',
        'phone' => '+15558889999',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'organization_id' => $organization->id,
    ])->assertForbidden();
});

it('isolates patients by organization tenant scope', function (): void {
    $owner = User::factory()->create();
    $organizationA = $this->createOrganizationForUser($owner);
    $organizationB = $this->createOrganizationForUser($owner, [
        'name' => 'Org B',
        'slug' => 'org-b-'.fake()->unique()->numerify('####'),
    ]);

    $this->actingAsOrganizationAdmin($organizationA);
    $patientA = $this->createPatientProfile($organizationA);
    $this->createPatientProfile($organizationB);

    $response = $this->withOrganizationHeader($organizationA)->getJson('/api/v1/patients');

    $response->assertOk();
    expect(collect($response->json('data'))->pluck('id')->all())->toBe([$patientA->id]);
});
