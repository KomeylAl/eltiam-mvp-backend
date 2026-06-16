<?php

namespace App\Domains\Patients;

use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Patients\Policies\ClinicalNotePolicy;
use App\Domains\Patients\Policies\EmergencyContactPolicy;
use App\Domains\Patients\Policies\PatientPolicy;
use App\Shared\Providers\AbstractDomainServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

class PatientsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Patients';
    }

    public function boot(): void
    {
        Gate::policy(PatientProfile::class, PatientPolicy::class);
        Gate::policy(ClinicalNote::class, ClinicalNotePolicy::class);
        Gate::policy(EmergencyContact::class, EmergencyContactPolicy::class);

        Route::bind('patient', fn (string $value): PatientProfile => PatientProfile::query()->findOrFail($value));
        Route::bind('note', fn (string $value): ClinicalNote => ClinicalNote::query()->findOrFail($value));
        Route::bind('contact', fn (string $value): EmergencyContact => EmergencyContact::query()->findOrFail($value));
    }
}
