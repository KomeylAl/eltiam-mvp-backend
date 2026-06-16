<?php

namespace App\Domains\Organizations\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\CreateOrganizationData;
use App\Domains\Organizations\Data\OrganizationStatus;
use App\Domains\Organizations\Data\UpdateOrganizationData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Domains\Organizations\Models\OrganizationSettings;
use App\Shared\Enums\Role;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class OrganizationService extends AbstractService
{
    public function __construct(
        private SubscriptionService $subscriptionService,
        private OrganizationRoleSyncService $roleSyncService,
    ) {}

    public function list(User $user, int $perPage = 25): LengthAwarePaginator
    {
        return $this->queryForUser($user)
            ->with(['owner', 'settings', 'activeSubscription'])
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): Organization
    {
        return Organization::query()
            ->with(['owner', 'settings', 'activeSubscription', 'members.user'])
            ->findOrFail($id);
    }

    public function create(CreateOrganizationData $data, User $creator): Organization
    {
        return $this->transaction(function () use ($data, $creator): Organization {
            $ownerUserId = $data->ownerUserId ?? $creator->id;
            $slug = $this->resolveSlug($data->name, $data->slug);

            $organization = Organization::query()->create([
                'name' => $data->name,
                'slug' => $slug,
                'email' => $data->email,
                'phone' => $data->phone,
                'address' => $data->address,
                'logo' => $data->logo,
                'status' => $data->status,
                'owner_user_id' => $ownerUserId,
            ]);

            OrganizationSettings::query()->create([
                'organization_id' => $organization->id,
                'timezone' => $data->timezone,
                'language' => $data->language,
                'notification_preferences' => $data->notificationPreferences,
            ]);

            $this->subscriptionService->createTrialSubscription($organization);

            OrganizationMember::query()->create([
                'organization_id' => $organization->id,
                'user_id' => $ownerUserId,
                'role_in_organization' => Role::OrganizationAdmin->value,
                'joined_at' => now(),
            ]);

            $owner = User::query()->findOrFail($ownerUserId);
            $this->roleSyncService->syncForMembershipChange($owner);

            return $organization->load(['owner', 'settings', 'activeSubscription']);
        });
    }

    public function update(Organization $organization, UpdateOrganizationData $data): Organization
    {
        return $this->transaction(function () use ($organization, $data): Organization {
            $attributes = array_filter([
                'name' => $data->name,
                'email' => $data->email,
                'phone' => $data->phone,
                'address' => $data->address,
                'logo' => $data->logo,
                'status' => $data->status,
                'owner_user_id' => $data->ownerUserId,
            ], fn (mixed $value): bool => $value !== null);

            if ($data->slug !== null) {
                $attributes['slug'] = $this->resolveSlug(
                    $data->name ?? $organization->name,
                    $data->slug,
                    $organization->id,
                );
            } elseif ($data->name !== null && $data->name !== $organization->name) {
                $attributes['slug'] = $this->resolveSlug($data->name, null, $organization->id);
            }

            if ($attributes !== []) {
                $organization->update($attributes);
            }

            return $organization->fresh(['owner', 'settings', 'activeSubscription']);
        });
    }

    public function delete(Organization $organization): void
    {
        $organization->delete();
    }

    /**
     * @return Builder<Organization>
     */
    private function queryForUser(User $user): Builder
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return Organization::query();
        }

        $organizationIds = $user->organizationMemberships()
            ->pluck('organization_id')
            ->merge($user->ownedOrganizations()->pluck('id'))
            ->unique()
            ->values()
            ->all();

        return Organization::query()->whereIn('id', $organizationIds);
    }

    private function resolveSlug(string $name, ?string $slug = null, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($slug ?? $name);
        $candidate = $baseSlug;
        $suffix = 1;

        while ($this->slugExists($candidate, $ignoreId)) {
            $candidate = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    private function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Organization::query()
            ->when($ignoreId !== null, fn (Builder $query): Builder => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists();
    }
}
