<?php

namespace App\Shared\Middleware;

use App\Shared\Context\OrganizationContext;
use App\Shared\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizationContext
{
    public function __construct(
        private OrganizationContext $organizationContext,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            $this->organizationContext->setSuperAdmin(true);

            $organizationId = $this->resolveOrganizationIdFromHeader($request);

            if ($organizationId !== null) {
                $this->organizationContext->setOrganizationId($organizationId);
            }

            return $next($request);
        }

        $this->organizationContext->setStrictTenantScope(true);

        $organizationId = $this->resolveOrganizationIdFromHeader($request);

        if ($organizationId !== null) {
            if (! $user->belongsToOrganization($organizationId)) {
                abort(403, 'Organization access denied.');
            }

            $this->organizationContext->setOrganizationId($organizationId);

            return $next($request);
        }

        $defaultOrganizationId = $this->resolveDefaultOrganizationId($user);

        if ($defaultOrganizationId !== null) {
            $this->organizationContext->setOrganizationId($defaultOrganizationId);
        }

        return $next($request);
    }

    private function resolveOrganizationIdFromHeader(Request $request): ?int
    {
        $header = config('eltiam.organization.header', 'X-Organization-Id');
        $organizationId = $request->header($header);

        if (! is_numeric($organizationId)) {
            return null;
        }

        return (int) $organizationId;
    }

    private function resolveDefaultOrganizationId(\App\Domains\IdentityAccess\Models\User $user): ?int
    {
        $organizationIds = $user->organizationMemberships()
            ->pluck('organization_id')
            ->merge($user->ownedOrganizations()->pluck('id'))
            ->unique()
            ->values();

        if ($organizationIds->count() === 1) {
            return (int) $organizationIds->first();
        }

        return null;
    }
}
