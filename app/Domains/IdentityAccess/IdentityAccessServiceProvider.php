<?php

namespace App\Domains\IdentityAccess;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\IdentityAccess\Policies\PermissionPolicy;
use App\Domains\IdentityAccess\Policies\RolePolicy;
use App\Domains\IdentityAccess\Policies\UserPolicy;
use App\Shared\Providers\AbstractDomainServiceProvider;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class IdentityAccessServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'IdentityAccess';
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
    }
}
