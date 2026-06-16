<?php

namespace App\Domains\Organizations;

use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Policies\OrganizationPolicy;
use App\Shared\Providers\AbstractDomainServiceProvider;
use Illuminate\Support\Facades\Gate;

class OrganizationsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Organizations';
    }

    public function boot(): void
    {
        Gate::policy(Organization::class, OrganizationPolicy::class);
    }
}
