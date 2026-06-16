<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Shared\Enums\Role;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('lists organization members', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->getJson("/api/v1/organizations/{$organization->id}/members");

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data');
});

it('adds a member to an organization', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);
    $newMember = User::factory()->create();

    $response = $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $newMember->id,
        'role_in_organization' => Role::Therapist->value,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.user_id', $newMember->id)
        ->assertJsonPath('data.role_in_organization', Role::Therapist->value);

    expect(OrganizationMember::query()
        ->where('organization_id', $organization->id)
        ->where('user_id', $newMember->id)
        ->exists())->toBeTrue();
});

it('prevents duplicate member assignment', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);
    $member = User::factory()->create();

    $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $member->id,
        'role_in_organization' => Role::Therapist->value,
    ])->assertCreated();

    $response = $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $member->id,
        'role_in_organization' => Role::Patient->value,
    ]);

    $response->assertUnprocessable()->assertJsonPath('success', false);
});

it('removes a member from an organization', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);
    $member = User::factory()->create();

    $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $member->id,
        'role_in_organization' => Role::Therapist->value,
    ])->assertCreated();

    $response = $this->deleteJson("/api/v1/organizations/{$organization->id}/members/{$member->id}");

    $response->assertOk()->assertJsonPath('success', true);
    expect(OrganizationMember::query()->where('user_id', $member->id)->exists())->toBeFalse();
});

it('forbids therapist from managing members', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsTherapistUser($organization);

    $this->getJson("/api/v1/organizations/{$organization->id}/members")->assertForbidden();
});
