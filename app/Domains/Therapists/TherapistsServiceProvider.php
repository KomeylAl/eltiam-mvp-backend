<?php

namespace App\Domains\Therapists;

use App\Domains\Therapists\Models\TherapistProfile;
use App\Domains\Therapists\Policies\TherapistPolicy;
use App\Shared\Providers\AbstractDomainServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

class TherapistsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Therapists';
    }

    public function boot(): void
    {
        Gate::policy(TherapistProfile::class, TherapistPolicy::class);

        Route::bind('therapist', fn (string $value): TherapistProfile => TherapistProfile::query()->findOrFail($value));
    }
}
