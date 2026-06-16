<?php

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('assigns spatie role when a member is added', function (): void {
    $this->actingAsSuperAdminUser();
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $newMember = User::factory()->create();

    $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $newMember->id,
        'role_in_organization' => Role::Therapist->value,
    ])->assertCreated();

    expect($newMember->fresh()->hasRole(Role::Therapist->value))->toBeTrue();
});

it('syncs organization admin spatie role when organization is created', function (): void {
    $this->actingAsSuperAdminUser();
    $owner = User::factory()->create();

    $this->postJson('/api/v1/organizations', [
        'name' => 'Role Sync Clinic',
        'owner_user_id' => $owner->id,
    ])->assertCreated();

    expect($owner->fresh()->hasRole(Role::OrganizationAdmin->value))->toBeTrue();
});

it('removes spatie role when membership is removed and role is unused', function (): void {
    $this->actingAsSuperAdminUser();
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $member = User::factory()->create();

    $this->postJson("/api/v1/organizations/{$organization->id}/members", [
        'user_id' => $member->id,
        'role_in_organization' => Role::Therapist->value,
    ])->assertCreated();

    expect($member->fresh()->hasRole(Role::Therapist->value))->toBeTrue();

    $this->deleteJson("/api/v1/organizations/{$organization->id}/members/{$member->id}")
        ->assertOk();

    expect($member->fresh()->hasRole(Role::Therapist->value))->toBeFalse();
});

it('retains spatie role when user still has the role in another organization', function (): void {
    $this->actingAsSuperAdminUser();
    $owner = User::factory()->create();
    $firstOrganization = $this->createOrganizationForUser($owner);
    $secondOrganization = $this->createOrganizationForUser($owner, [
        'name' => 'Second Organization',
        'slug' => 'second-org-'.fake()->unique()->numerify('####'),
    ]);
    $member = User::factory()->create();

    foreach ([$firstOrganization, $secondOrganization] as $organization) {
        $this->postJson("/api/v1/organizations/{$organization->id}/members", [
            'user_id' => $member->id,
            'role_in_organization' => Role::Therapist->value,
        ])->assertCreated();
    }

    $this->deleteJson("/api/v1/organizations/{$firstOrganization->id}/members/{$member->id}")
        ->assertOk();

    expect($member->fresh()->hasRole(Role::Therapist->value))->toBeTrue();
});
