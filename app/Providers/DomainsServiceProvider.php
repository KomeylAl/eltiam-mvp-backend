<?php

namespace App\Providers;

use App\Domains\Analytics\AnalyticsServiceProvider;
use App\Domains\AssessmentEngine\AssessmentEngineServiceProvider;
use App\Domains\AuditLogs\AuditLogsServiceProvider;
use App\Domains\CrisisManagement\CrisisManagementServiceProvider;
use App\Domains\IdentityAccess\IdentityAccessServiceProvider;
use App\Domains\InterventionEngine\InterventionEngineServiceProvider;
use App\Domains\Notifications\NotificationsServiceProvider;
use App\Domains\Organizations\OrganizationsServiceProvider;
use App\Domains\Patients\PatientsServiceProvider;
use App\Domains\SafetyPlans\SafetyPlansServiceProvider;
use App\Domains\Therapists\TherapistsServiceProvider;
use Illuminate\Support\ServiceProvider;

class DomainsServiceProvider extends ServiceProvider
{
    /**
     * @var array<int, class-string<ServiceProvider>>
     */
    public array $providers = [
        IdentityAccessServiceProvider::class,
        OrganizationsServiceProvider::class,
        TherapistsServiceProvider::class,
        PatientsServiceProvider::class,
        AssessmentEngineServiceProvider::class,
        InterventionEngineServiceProvider::class,
        SafetyPlansServiceProvider::class,
        CrisisManagementServiceProvider::class,
        NotificationsServiceProvider::class,
        AnalyticsServiceProvider::class,
        AuditLogsServiceProvider::class,
    ];

    public function register(): void
    {
        foreach ($this->providers as $provider) {
            $this->app->register($provider);
        }
    }
}
