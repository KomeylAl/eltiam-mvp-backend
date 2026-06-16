<?php

use Spatie\Permission\Models\Role;
use Tests\Support\InteractsWithIdentityAccess;

uses(InteractsWithIdentityAccess::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('lists roles for authorized users', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->getJson('/api/v1/roles');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data', 'meta']);
});

it('creates a role with permissions', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->postJson('/api/v1/roles', [
        'name' => 'content_manager',
        'permissions' => ['users.view', 'roles.view'],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'content_manager');

    $role = Role::query()->where('name', 'content_manager')->first();
    expect($role)->not->toBeNull()
        ->and($role->hasPermissionTo('users.view'))->toBeTrue()
        ->and($role->hasPermissionTo('roles.view'))->toBeTrue();
});

it('updates role permissions', function (): void {
    $this->actingAsSuperAdminUser();

    $role = Role::query()->create([
        'name' => 'custom_role',
        'guard_name' => 'web',
    ]);

    $response = $this->putJson("/api/v1/roles/{$role->id}", [
        'permissions' => ['users.view', 'permissions.view'],
    ]);

    $response->assertOk();

    expect($role->fresh()->hasPermissionTo('permissions.view'))->toBeTrue();
});

it('deletes a custom role', function (): void {
    $this->actingAsSuperAdminUser();

    $role = Role::query()->create([
        'name' => 'temporary_role',
        'guard_name' => 'web',
    ]);

    $response = $this->deleteJson("/api/v1/roles/{$role->id}");

    $response->assertOk();
    expect(Role::query()->find($role->id))->toBeNull();
});

it('prevents deleting system roles', function (): void {
    $this->actingAsSuperAdminUser();

    $role = Role::query()->where('name', 'super_admin')->firstOrFail();

    $response = $this->deleteJson("/api/v1/roles/{$role->id}");

    $response->assertUnprocessable()->assertJsonPath('success', false);
});

it('forbids role management without permission', function (): void {
    $this->actingAsUserWithPermissions(['users.view']);

    $this->getJson('/api/v1/roles')->assertForbidden();
});
