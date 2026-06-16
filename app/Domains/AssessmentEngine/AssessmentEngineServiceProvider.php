<?php

namespace App\Domains\AssessmentEngine;

use App\Shared\Providers\AbstractDomainServiceProvider;

class AssessmentEngineServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'AssessmentEngine';
    }
}
