<?php

use App\Domains\Organizations\Data\SubscriptionStatus;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('shows organization settings', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->getJson("/api/v1/organizations/{$organization->id}/settings");

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.timezone', 'UTC')
        ->assertJsonPath('data.language', 'en');
});

it('updates organization settings', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->putJson("/api/v1/organizations/{$organization->id}/settings", [
        'timezone' => 'America/New_York',
        'language' => 'es',
        'notification_preferences' => ['email' => false, 'push' => true],
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.timezone', 'America/New_York')
        ->assertJsonPath('data.language', 'es')
        ->assertJsonPath('data.notification_preferences.push', true);

    expect($organization->fresh()->settings?->timezone)->toBe('America/New_York');
});

it('shows organization subscription', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->getJson("/api/v1/organizations/{$organization->id}/subscription");

    $response
        ->assertOk()
        ->assertJsonPath('data.plan_name', 'Trial')
        ->assertJsonPath('data.status', SubscriptionStatus::Trial->value);
});

it('allows super admin to update subscription', function (): void {
    $admin = $this->actingAsSuperAdminUser();
    $organization = $this->createOrganizationForUser($admin);

    $response = $this->putJson("/api/v1/organizations/{$organization->id}/subscription", [
        'plan_name' => 'Enterprise',
        'status' => SubscriptionStatus::Active->value,
        'expires_at' => now()->addYear()->toISOString(),
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.plan_name', 'Enterprise')
        ->assertJsonPath('data.status', SubscriptionStatus::Active->value);
});

it('forbids organization admin from updating subscription', function (): void {
    $owner = \App\Domains\IdentityAccess\Models\User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);

    $this->putJson("/api/v1/organizations/{$organization->id}/subscription", [
        'plan_name' => 'Enterprise',
        'status' => SubscriptionStatus::Active->value,
    ])->assertForbidden();
});

it('allows organization admin to view subscription', function (): void {
    $owner = \App\Domains\IdentityAccess\Models\User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $this->actingAsOrganizationAdmin($organization);

    $this->getJson("/api/v1/organizations/{$organization->id}/subscription")
        ->assertOk()
        ->assertJsonPath('data.plan_name', 'Trial');
});
