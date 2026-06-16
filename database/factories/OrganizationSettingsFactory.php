<?php

namespace Database\Factories;

use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationSettings;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationSettings>
 */
class OrganizationSettingsFactory extends Factory
{
    protected $model = OrganizationSettings::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'timezone' => 'UTC',
            'language' => 'en',
            'notification_preferences' => [
                'email' => true,
                'push' => false,
            ],
        ];
    }
}
