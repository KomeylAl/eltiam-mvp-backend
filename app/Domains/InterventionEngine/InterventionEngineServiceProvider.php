<?php

namespace App\Domains\InterventionEngine;

use App\Shared\Providers\AbstractDomainServiceProvider;

class InterventionEngineServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'InterventionEngine';
    }
}
