<?php

namespace App\Domains\Analytics;

use App\Shared\Providers\AbstractDomainServiceProvider;

class AnalyticsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Analytics';
    }
}
