<?php

namespace App\Shared\Concerns;

use App\Shared\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Builder;

trait WithoutOrganizationScope
{
    /**
     * @return Builder<static>
     */
    public static function withoutOrganizationScope(): Builder
    {
        return static::withoutGlobalScope(OrganizationScope::class);
    }
}
