<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\SubscriptionStatus;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\Subscription;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('creates an organization with trial subscription', function (): void {
    $this->actingAsSuperAdminUser();

    $owner = User::factory()->create();

    $response = $this->postJson('/api/v1/organizations', [
        'name' => 'Sunrise Health',
        'email' => 'info@sunrise.test',
        'owner_user_id' => $owner->id,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'Sunrise Health')
        ->assertJsonPath('data.subscription.plan_name', 'Trial')
        ->assertJsonPath('data.subscription.status', SubscriptionStatus::Trial->value);

    $organization = Organization::query()->where('name', 'Sunrise Health')->first();
    expect($organization)->not->toBeNull()
        ->and($organization->settings)->not->toBeNull()
        ->and($organization->activeSubscription)->not->toBeNull()
        ->and($organization->activeSubscription->expires_at->greaterThan(now()->addDays(29)))->toBeTrue();
});

it('lists organizations for super admin', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $this->createOrganizationForUser($admin);

    $response = $this->getJson('/api/v1/organizations');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data', 'meta']);
});

it('updates an organization', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->putJson("/api/v1/organizations/{$organization->id}", [
        'name' => 'Updated Clinic Name',
        'phone' => '+15559876543',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Clinic Name')
        ->assertJsonPath('data.phone', '+15559876543');
});

it('soft deletes an organization', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->deleteJson("/api/v1/organizations/{$organization->id}");

    $response->assertOk()->assertJsonPath('success', true);
    expect(Organization::withTrashed()->find($organization->id)?->trashed())->toBeTrue();
});

it('allows organization admin to update own organization', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);

    $response = $this->putJson("/api/v1/organizations/{$organization->id}", [
        'name' => 'Admin Updated Name',
    ]);

    $response->assertOk()->assertJsonPath('data.name', 'Admin Updated Name');
});

it('forbids therapist from managing organizations', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsTherapistUser($organization);

    $this->getJson('/api/v1/organizations')->assertForbidden();
    $this->postJson('/api/v1/organizations', ['name' => 'Blocked Org'])->assertForbidden();
    $this->putJson("/api/v1/organizations/{$organization->id}", ['name' => 'Blocked'])->assertForbidden();
});

it('validates organization creation payload', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->postJson('/api/v1/organizations', []);

    $response
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Validation failed');
});
