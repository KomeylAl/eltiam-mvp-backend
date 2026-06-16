<?php

namespace Tests\Support;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\CreateOrganizationData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Organizations\Services\OrganizationRoleSyncService;
use App\Domains\Organizations\Services\OrganizationService;
use App\Shared\Enums\Role;
use Laravel\Sanctum\Sanctum;

trait InteractsWithOrganizations
{
    protected function createOrganizationForUser(User $owner, array $overrides = []): Organization
    {
        /** @var OrganizationService $service */
        $service = app(OrganizationService::class);

        return $service->create(
            CreateOrganizationData::fromArray(array_merge([
                'name' => 'Test Organization',
                'slug' => 'test-org-'.fake()->unique()->numerify('####'),
                'owner_user_id' => $owner->id,
            ], $overrides)),
            $owner,
        );
    }

    protected function syncOrganizationRoles(User $user): User
    {
        app(OrganizationRoleSyncService::class)->syncUserRoles($user);

        return $user->fresh(['roles', 'permissions']);
    }

    protected function createOrganizationAdminUser(?Organization $organization = null): User
    {
        $user = User::factory()->create();

        if ($organization !== null) {
            OrganizationMember::query()->firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'user_id' => $user->id,
                ],
                [
                    'role_in_organization' => Role::OrganizationAdmin->value,
                    'joined_at' => now(),
                ],
            );
        }

        return $this->syncOrganizationRoles($user);
    }

    protected function actingAsOrganizationAdmin(?Organization $organization = null): User
    {
        $user = $this->createOrganizationAdminUser($organization);
        Sanctum::actingAs($user);

        return $user;
    }

    protected function actingAsTherapistUser(?Organization $organization = null): User
    {
        $user = User::factory()->create();

        if ($organization !== null) {
            OrganizationMember::query()->create([
                'organization_id' => $organization->id,
                'user_id' => $user->id,
                'role_in_organization' => Role::Therapist->value,
                'joined_at' => now(),
            ]);

            $user = $this->syncOrganizationRoles($user);
        }

        Sanctum::actingAs($user);

        return $user;
    }
}
