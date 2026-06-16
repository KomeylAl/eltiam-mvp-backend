<?php

namespace App\Domains\CrisisManagement;

use App\Shared\Providers\AbstractDomainServiceProvider;

class CrisisManagementServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'CrisisManagement';
    }
}
