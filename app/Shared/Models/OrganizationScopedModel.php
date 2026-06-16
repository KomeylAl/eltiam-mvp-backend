<?php

namespace App\Shared\Models;

use App\Shared\Concerns\BelongsToOrganization;
use App\Shared\Concerns\WithoutOrganizationScope;

/**
 * Base model for tenant-owned records (e.g. future Therapist, Patient entities).
 *
 * Applies {@see BelongsToOrganization} for automatic organization_id scoping and assignment.
 */
abstract class OrganizationScopedModel extends BaseModel
{
    use BelongsToOrganization;
    use WithoutOrganizationScope;
}
