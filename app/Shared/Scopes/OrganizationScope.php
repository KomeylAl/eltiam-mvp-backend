<?php

namespace App\Shared\Scopes;

use App\Shared\Context\OrganizationContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OrganizationScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(OrganizationContext::class);

        if ($context->isSuperAdmin()) {
            return;
        }

        $organizationId = $context->getOrganizationId();

        if ($organizationId === null) {
            if ($context->hasStrictTenantScope()) {
                $builder->whereRaw('1 = 0');
            }

            return;
        }

        $column = method_exists($model, 'getOrganizationIdColumn')
            ? $model->getOrganizationIdColumn()
            : 'organization_id';

        $builder->where($model->getTable().'.'.$column, $organizationId);
    }
}
