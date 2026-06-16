<?php

use App\Shared\Context\OrganizationContext;

it('exposes the api health endpoint', function (): void {
    $response = $this->getJson('/api/v1/health');

    $response
        ->assertOk()
        ->assertJsonPath('data.status', 'ok')
        ->assertJsonPath('data.service', 'Eltiam');
});

it('registers all domain service providers', function (): void {
    $providers = [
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

    foreach ($providers as $provider) {
        expect(app()->getProvider($provider))->not->toBeNull();
    }
});

it('binds organization context as a singleton', function (): void {
    $first = app(OrganizationContext::class);
    $second = app(OrganizationContext::class);

    expect($first)->toBe($second);
});
