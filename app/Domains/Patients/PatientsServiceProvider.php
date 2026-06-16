<?php

namespace App\Domains\Patients;

use App\Shared\Providers\AbstractDomainServiceProvider;

class PatientsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Patients';
    }
}
