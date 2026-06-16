<?php

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Services\OrganizationRoleSyncService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (! class_exists(OrganizationRoleSyncService::class)) {
            return;
        }

        /** @var OrganizationRoleSyncService $roleSyncService */
        $roleSyncService = app(OrganizationRoleSyncService::class);

        User::query()
            ->whereHas('organizationMemberships')
            ->orWhereHas('ownedOrganizations')
            ->distinct()
            ->orderBy('id')
            ->each(function (User $user) use ($roleSyncService): void {
                $roleSyncService->syncUserRoles($user);
            });
    }

    public function down(): void
    {
        //
    }
};
