<?php

use Spatie\Permission\Models\Permission;
use Tests\Support\InteractsWithIdentityAccess;

uses(InteractsWithIdentityAccess::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();
});

it('lists permissions for authorized users', function (): void {
    $this->actingAsSuperAdminUser();

    $response = $this->getJson('/api/v1/permissions');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data', 'meta']);
});

it('shows a single permission', function (): void {
    $this->actingAsSuperAdminUser();

    $permission = Permission::query()->where('name', 'users.view')->firstOrFail();

    $response = $this->getJson("/api/v1/permissions/{$permission->id}");

    $response
        ->assertOk()
        ->assertJsonPath('data.name', 'users.view');
});

it('forbids permission access without permission', function (): void {
    $this->actingAsUserWithPermissions(['users.view']);

    $this->getJson('/api/v1/permissions')->assertForbidden();
});
