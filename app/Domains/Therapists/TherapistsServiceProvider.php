<?php

namespace App\Domains\Therapists;

use App\Shared\Providers\AbstractDomainServiceProvider;

class TherapistsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Therapists';
    }
}
