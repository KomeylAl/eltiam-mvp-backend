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
            'therapists.view',
            'therapists.create',
            'therapists.update',
            'therapists.delete',
            'therapists.assign_patients',
            'patients.view',
            'patients.create',
            'patients.update',
            'patients.delete',
            'clinical_notes.view',
            'clinical_notes.create',
            'clinical_notes.update',
            'clinical_notes.delete',
            'emergency_contacts.view',
            'emergency_contacts.create',
            'emergency_contacts.update',
            'emergency_contacts.delete',
            'assessment_templates.view',
            'assessment_templates.create',
            'assessment_templates.update',
            'assessment_templates.delete',
            'assessment_assignments.view',
            'assessment_assignments.create',
            'assessment_assignments.delete',
            'assessment_sessions.view',
            'assessment_sessions.submit',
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
                'therapists.view',
                'therapists.create',
                'therapists.update',
                'therapists.delete',
                'therapists.assign_patients',
                'patients.view',
                'patients.create',
                'patients.update',
                'patients.delete',
                'clinical_notes.view',
                'clinical_notes.create',
                'clinical_notes.update',
                'clinical_notes.delete',
                'emergency_contacts.view',
                'emergency_contacts.create',
                'emergency_contacts.update',
                'emergency_contacts.delete',
                'assessment_templates.view',
                'assessment_assignments.view',
                'assessment_sessions.view',
            ],
            'therapist' => [
                'therapists.view',
                'patients.view',
                'patients.create',
                'patients.update',
                'clinical_notes.view',
                'clinical_notes.create',
                'clinical_notes.update',
                'clinical_notes.delete',
                'emergency_contacts.view',
                'emergency_contacts.create',
                'emergency_contacts.update',
                'assessment_templates.view',
                'assessment_templates.create',
                'assessment_templates.update',
                'assessment_templates.delete',
                'assessment_assignments.view',
                'assessment_assignments.create',
                'assessment_assignments.delete',
                'assessment_sessions.view',
            ],
            'patient' => [
                'patients.view',
                'emergency_contacts.view',
                'emergency_contacts.create',
                'emergency_contacts.update',
                'emergency_contacts.delete',
                'assessment_sessions.view',
                'assessment_sessions.submit',
            ],
        ];
    }
}
