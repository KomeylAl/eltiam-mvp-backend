<?php

namespace Database\Seeders;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\CreateOrganizationData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationService;
use App\Shared\Enums\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->firstOrCreate(
            ['email' => 'orgadmin@eltiam.test'],
            [
                'first_name' => 'Organization',
                'last_name' => 'Admin',
                'phone' => '+10000000002',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $owner->assignRole(Role::OrganizationAdmin->value);

        if (Organization::query()->where('slug', 'demo-clinic')->exists()) {
            return;
        }

        /** @var OrganizationService $organizationService */
        $organizationService = app(OrganizationService::class);

        $organizationService->create(
            CreateOrganizationData::fromArray([
                'name' => 'Demo Clinic',
                'slug' => 'demo-clinic',
                'email' => 'contact@demo-clinic.test',
                'owner_user_id' => $owner->id,
            ]),
            $owner,
        );
    }
}
