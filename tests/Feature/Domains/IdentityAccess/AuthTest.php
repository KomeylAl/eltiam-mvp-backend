<?php

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use Tests\Support\InteractsWithIdentityAccess;

uses(InteractsWithIdentityAccess::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('allows a user to login with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'login@eltiam.test',
        'password' => 'password123',
    ]);
    $user->assignRole(Role::Therapist->value);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'login@eltiam.test',
        'password' => 'password123',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.email', 'login@eltiam.test')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user',
                'roles',
                'permissions',
                'token',
            ],
        ]);
});

it('rejects login for invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'login@eltiam.test',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'login@eltiam.test',
        'password' => 'wrong-password',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Validation failed');
});

it('rejects login for inactive users', function (): void {
    User::factory()->inactive()->create([
        'email' => 'inactive@eltiam.test',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'inactive@eltiam.test',
        'password' => 'password123',
    ]);

    $response->assertUnprocessable()->assertJsonPath('success', false);
});

it('allows an authenticated user to logout', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('test-token');

    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/auth/logout');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Logout successful');

    expect($user->tokens()->count())->toBe(0);
});

it('returns the authenticated profile via me endpoint', function (): void {
    $user = $this->actingAsSuperAdminUser();

    $response = $this->getJson('/api/v1/auth/me');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonStructure([
            'data' => [
                'id',
                'first_name',
                'last_name',
                'email',
                'roles',
                'permissions',
            ],
        ]);
});

it('requires authentication for protected routes', function (): void {
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
});
