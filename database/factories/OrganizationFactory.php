<?php

namespace Database\Factories;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\OrganizationStatus;
use App\Domains\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    protected $model = Organization::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->numerify('+1##########'),
            'address' => fake()->address(),
            'logo' => null,
            'status' => OrganizationStatus::Active,
            'owner_user_id' => User::factory(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => OrganizationStatus::Inactive,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => OrganizationStatus::Suspended,
        ]);
    }
}
