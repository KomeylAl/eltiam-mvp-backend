<?php

namespace App\Domains\AuditLogs;

use App\Shared\Providers\AbstractDomainServiceProvider;

class AuditLogsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'AuditLogs';
    }
}
