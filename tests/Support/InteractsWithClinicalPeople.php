<?php

namespace Tests\Support;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Context\OrganizationContext;

trait InteractsWithClinicalPeople
{
    protected function withOrganizationHeader(Organization $organization): static
    {
        app(OrganizationContext::class)->setOrganizationId($organization->id);
        app(OrganizationContext::class)->setStrictTenantScope(true);

        return $this->withHeader('X-Organization-Id', (string) $organization->id);
    }

    protected function createTherapistProfile(Organization $organization, ?User $user = null): TherapistProfile
    {
        $user ??= User::factory()->create();

        return TherapistProfile::withoutOrganizationScope()->create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'specialization' => 'Clinical Psychology',
            'is_active' => true,
        ]);
    }

    protected function createPatientProfile(Organization $organization, ?User $user = null): PatientProfile
    {
        $user ??= User::factory()->create();

        return PatientProfile::withoutOrganizationScope()->create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
        ]);
    }
}
