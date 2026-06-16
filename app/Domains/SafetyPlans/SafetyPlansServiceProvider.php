<?php

namespace App\Domains\SafetyPlans;

use App\Shared\Providers\AbstractDomainServiceProvider;

class SafetyPlansServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'SafetyPlans';
    }
}
