<?php

namespace App\Shared\Policies\Concerns;

use App\Shared\Context\OrganizationContext;
use Illuminate\Database\Eloquent\Model;

trait ChecksOrganizationAccess
{
    protected function belongsToCurrentOrganization(Model $model): bool
    {
        $context = app(OrganizationContext::class);

        if ($context->isSuperAdmin()) {
            return true;
        }

        if (! $model->offsetExists('organization_id')) {
            return false;
        }

        $organizationId = $context->getOrganizationId();

        if ($organizationId === null) {
            return false;
        }

        return (int) $model->getAttribute('organization_id') === $organizationId;
    }
}
