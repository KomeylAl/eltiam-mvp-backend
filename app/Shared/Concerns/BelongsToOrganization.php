<?php

namespace App\Shared\Concerns;

use App\Domains\Organizations\Models\Organization;
use App\Shared\Context\OrganizationContext;
use App\Shared\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToOrganization
{
    public static function bootBelongsToOrganization(): void
    {
        static::addGlobalScope(new OrganizationScope);

        static::creating(function (Model $model): void {
            if ($model->getAttribute($model->getOrganizationIdColumn()) !== null) {
                return;
            }

            $organizationId = app(OrganizationContext::class)->getOrganizationId();

            if ($organizationId !== null) {
                $model->setAttribute($model->getOrganizationIdColumn(), $organizationId);
            }
        });
    }

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, $this->getOrganizationIdColumn());
    }

    public function getOrganizationIdColumn(): string
    {
        return 'organization_id';
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForOrganization(Builder $query, int $organizationId): Builder
    {
        return $query->where($this->getOrganizationIdColumn(), $organizationId);
    }
}
