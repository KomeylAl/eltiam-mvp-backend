<?php

namespace App\Shared\Concerns;

use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Shared\Context\OrganizationContext;
use App\Shared\Enums\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasOrganizationMembership
{
    /**
     * @return HasMany<OrganizationMember, $this>
     */
    public function organizationMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /**
     * @return HasMany<Organization, $this>
     */
    public function ownedOrganizations(): HasMany
    {
        return $this->hasMany(Organization::class, 'owner_user_id');
    }

    /**
     * @return BelongsToMany<Organization, $this>
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_members')
            ->withPivot(['role_in_organization', 'joined_at'])
            ->withTimestamps();
    }

    public function belongsToOrganization(int $organizationId): bool
    {
        if ($this->ownedOrganizations()->whereKey($organizationId)->exists()) {
            return true;
        }

        return $this->organizationMemberships()
            ->where('organization_id', $organizationId)
            ->exists();
    }

    public function isOrganizationAdminOf(int $organizationId): bool
    {
        if ($this->ownedOrganizations()->whereKey($organizationId)->exists()) {
            return true;
        }

        return $this->organizationMemberships()
            ->where('organization_id', $organizationId)
            ->where('role_in_organization', Role::OrganizationAdmin->value)
            ->exists();
    }

    public function roleInOrganization(?int $organizationId = null): ?string
    {
        $organizationId ??= app(OrganizationContext::class)->getOrganizationId();

        if ($organizationId === null) {
            return null;
        }

        if ($this->ownedOrganizations()->whereKey($organizationId)->exists()) {
            return Role::OrganizationAdmin->value;
        }

        return $this->organizationMemberships()
            ->where('organization_id', $organizationId)
            ->value('role_in_organization');
    }
}
