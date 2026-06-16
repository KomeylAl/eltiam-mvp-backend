<?php

namespace App\Shared\Support;

final class Domains
{
    /**
     * @return list<class-string>
     */
    public static function serviceProviders(): array
    {
        return [
            \App\Domains\IdentityAccess\IdentityAccessServiceProvider::class,
            \App\Domains\Organizations\OrganizationsServiceProvider::class,
            \App\Domains\Therapists\TherapistsServiceProvider::class,
            \App\Domains\Patients\PatientsServiceProvider::class,
            \App\Domains\AssessmentEngine\AssessmentEngineServiceProvider::class,
            \App\Domains\InterventionEngine\InterventionEngineServiceProvider::class,
            \App\Domains\SafetyPlans\SafetyPlansServiceProvider::class,
            \App\Domains\CrisisManagement\CrisisManagementServiceProvider::class,
            \App\Domains\Notifications\NotificationsServiceProvider::class,
            \App\Domains\Analytics\AnalyticsServiceProvider::class,
            \App\Domains\AuditLogs\AuditLogsServiceProvider::class,
        ];
    }
}
