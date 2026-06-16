<?php

namespace Database\Factories;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationMember;
use App\Shared\Enums\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationMember>
 */
class OrganizationMemberFactory extends Factory
{
    protected $model = OrganizationMember::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'user_id' => User::factory(),
            'role_in_organization' => Role::Therapist->value,
            'joined_at' => now(),
        ];
    }

    public function organizationAdmin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role_in_organization' => Role::OrganizationAdmin->value,
        ]);
    }
}
