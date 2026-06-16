<?php

namespace App\Shared\Context;

class OrganizationContext
{
    private ?int $organizationId = null;

    private bool $superAdmin = false;

    private bool $strictTenantScope = false;

    public function setOrganizationId(?int $organizationId): void
    {
        $this->organizationId = $organizationId;
    }

    public function getOrganizationId(): ?int
    {
        return $this->organizationId;
    }

    public function setSuperAdmin(bool $superAdmin): void
    {
        $this->superAdmin = $superAdmin;
    }

    public function isSuperAdmin(): bool
    {
        return $this->superAdmin;
    }

    public function setStrictTenantScope(bool $strictTenantScope): void
    {
        $this->strictTenantScope = $strictTenantScope;
    }

    public function hasStrictTenantScope(): bool
    {
        return $this->strictTenantScope;
    }

    public function clear(): void
    {
        $this->organizationId = null;
        $this->superAdmin = false;
        $this->strictTenantScope = false;
    }
}
