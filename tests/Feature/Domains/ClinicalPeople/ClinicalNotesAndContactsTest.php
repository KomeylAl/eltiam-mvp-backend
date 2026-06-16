<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Shared\Enums\Role;
use Laravel\Sanctum\Sanctum;
use Tests\Support\InteractsWithClinicalPeople;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class, InteractsWithClinicalPeople::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('manages emergency contacts for a patient', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);
    $patient = $this->createPatientProfile($organization);

    $create = $this->withOrganizationHeader($organization)->postJson("/api/v1/patients/{$patient->id}/contacts", [
        'full_name' => 'Jane Contact',
        'relationship' => 'spouse',
        'phone' => '+15550001111',
        'priority' => 1,
    ]);

    $create->assertCreated()->assertJsonPath('data.full_name', 'Jane Contact');

    $contact = EmergencyContact::withoutOrganizationScope()->where('patient_profile_id', $patient->id)->first();

    $this->withOrganizationHeader($organization)->putJson("/api/v1/contacts/{$contact->id}", [
        'phone' => '+15550002222',
    ])->assertOk()->assertJsonPath('data.phone', '+15550002222');

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/contacts/{$contact->id}")
        ->assertOk();

    expect(EmergencyContact::withoutOrganizationScope()->find($contact->id))->toBeNull();
});

it('manages clinical notes for assigned patients', function (): void {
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

    $create = $this->withOrganizationHeader($organization)->postJson("/api/v1/patients/{$patient->id}/notes", [
        'note' => '<p>Initial session completed.</p>',
    ]);

    $create->assertCreated()->assertJsonPath('data.note', '<p>Initial session completed.</p>');

    $note = ClinicalNote::withoutOrganizationScope()->first();

    $this->withOrganizationHeader($organization)->putJson("/api/v1/notes/{$note->id}", [
        'note' => '<p>Updated note content.</p>',
    ])->assertOk();

    $this->withOrganizationHeader($organization)->deleteJson("/api/v1/notes/{$note->id}")
        ->assertOk();
});

it('allows patient to view own profile only', function (): void {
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
    $patient = $this->createPatientProfile($organization, $patientUser);
    $otherPatient = $this->createPatientProfile($organization);

    Sanctum::actingAs($patientUser);

    $this->withOrganizationHeader($organization)->getJson("/api/v1/patients/{$patient->id}")
        ->assertOk();

    $this->withOrganizationHeader($organization)->getJson("/api/v1/patients/{$otherPatient->id}")
        ->assertForbidden();
});
