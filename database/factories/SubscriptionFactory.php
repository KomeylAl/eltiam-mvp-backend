<?php

namespace Database\Factories;

use App\Domains\Organizations\Data\SubscriptionStatus;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'plan_name' => 'Trial',
            'starts_at' => now(),
            'expires_at' => now()->addDays(30),
            'status' => SubscriptionStatus::Trial,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'plan_name' => 'Professional',
            'status' => SubscriptionStatus::Active,
            'expires_at' => now()->addYear(),
        ]);
    }
}
