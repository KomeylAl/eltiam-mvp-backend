<?php

namespace Database\Seeders;

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role as RoleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'superadmin@eltiam.test'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'phone' => '+10000000001',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $user->assignRole(RoleEnum::SuperAdmin->value);
    }
}
