<?php

namespace App\Domains\AssessmentEngine;

use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\AssessmentEngine\Policies\AssessmentOptionPolicy;
use App\Domains\AssessmentEngine\Policies\AssessmentQuestionPolicy;
use App\Domains\AssessmentEngine\Policies\AssessmentSchedulePolicy;
use App\Domains\AssessmentEngine\Policies\AssessmentSessionPolicy;
use App\Domains\AssessmentEngine\Policies\AssessmentTemplatePolicy;
use App\Domains\AssessmentEngine\Policies\PatientAssessmentAssignmentPolicy;
use App\Shared\Providers\AbstractDomainServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

class AssessmentEngineServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'AssessmentEngine';
    }

    public function boot(): void
    {
        Gate::policy(AssessmentTemplate::class, AssessmentTemplatePolicy::class);
        Gate::policy(AssessmentQuestion::class, AssessmentQuestionPolicy::class);
        Gate::policy(AssessmentOption::class, AssessmentOptionPolicy::class);
        Gate::policy(AssessmentSchedule::class, AssessmentSchedulePolicy::class);
        Gate::policy(PatientAssessmentAssignment::class, PatientAssessmentAssignmentPolicy::class);
        Gate::policy(AssessmentSession::class, AssessmentSessionPolicy::class);

        Route::bind('template', fn (string $value): AssessmentTemplate => AssessmentTemplate::query()->findOrFail($value));
        Route::bind('question', fn (string $value): AssessmentQuestion => AssessmentQuestion::query()->findOrFail($value));
        Route::bind('option', fn (string $value): AssessmentOption => AssessmentOption::query()->findOrFail($value));
        Route::bind('schedule', fn (string $value): AssessmentSchedule => AssessmentSchedule::query()->findOrFail($value));
        Route::bind('assignment', fn (string $value): PatientAssessmentAssignment => PatientAssessmentAssignment::query()->findOrFail($value));
    }
}
