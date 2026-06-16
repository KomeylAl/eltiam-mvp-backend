<?php

namespace App\Domains\IdentityAccess\Data;

class PermissionDefinition
{
    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
            'permissions.view',
            'permissions.assign',
            'organizations.view',
            'organizations.create',
            'organizations.update',
            'organizations.delete',
            'organization_members.view',
            'organization_members.manage',
            'organization_settings.view',
            'organization_settings.update',
            'organization_subscriptions.view',
            'organization_subscriptions.update',
        ];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function roleAssignments(): array
    {
        $all = self::all();

        return [
            'super_admin' => $all,
            'organization_admin' => [
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
                'roles.view',
                'permissions.view',
                'permissions.assign',
                'organizations.view',
                'organizations.update',
                'organization_members.view',
                'organization_members.manage',
                'organization_settings.view',
                'organization_settings.update',
                'organization_subscriptions.view',
            ],
            'therapist' => [],
            'patient' => [],
        ];
    }
}
