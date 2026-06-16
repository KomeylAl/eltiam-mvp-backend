<?php

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use Tests\Support\InteractsWithIdentityAccess;

uses(InteractsWithIdentityAccess::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('lists users for authorized users', function (): void {
    $this->actingAsSuperAdminUser();
    User::factory()->count(2)->create();

    $response = $this->getJson('/api/v1/users');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data',
            'meta' => ['current_page', 'total'],
        ]);
});

it('creates a user', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->postJson('/api/v1/users', [
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@eltiam.test',
        'phone' => '+15551234567',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'roles' => [Role::Therapist->value],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.email', 'jane@eltiam.test');

    $user = User::query()->where('email', 'jane@eltiam.test')->first();
    expect($user)->not->toBeNull()
        ->and($user->hasRole(Role::Therapist->value))->toBeTrue();
});

it('shows a single user', function (): void {
    $this->actingAsSuperAdminUser();
    $user = User::factory()->create();

    $response = $this->getJson("/api/v1/users/{$user->id}");

    $response
        ->assertOk()
        ->assertJsonPath('data.id', $user->id);
});

it('updates a user', function (): void {
    $this->actingAsSuperAdminUser();
    $user = User::factory()->create([
        'first_name' => 'Old',
        'last_name' => 'Name',
    ]);

    $response = $this->putJson("/api/v1/users/{$user->id}", [
        'first_name' => 'New',
        'last_name' => 'Name',
        'roles' => [Role::Patient->value],
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.first_name', 'New');

    expect($user->fresh()->hasRole(Role::Patient->value))->toBeTrue();
});

it('soft deletes a user', function (): void {
    $this->actingAsSuperAdminUser();
    $user = User::factory()->create();

    $response = $this->deleteJson("/api/v1/users/{$user->id}");

    $response->assertOk()->assertJsonPath('success', true);
    expect(User::withTrashed()->find($user->id)?->trashed())->toBeTrue();
});

it('forbids user management without permission', function (): void {
    $user = User::factory()->create();
    \Laravel\Sanctum\Sanctum::actingAs($user);

    $this->getJson('/api/v1/users')->assertForbidden();
});

it('validates user creation payload', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->postJson('/api/v1/users', []);

    $response
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Validation failed');
});
