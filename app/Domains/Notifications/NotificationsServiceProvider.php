<?php

namespace App\Domains\Notifications;

use App\Shared\Providers\AbstractDomainServiceProvider;

class NotificationsServiceProvider extends AbstractDomainServiceProvider
{
    public function domainName(): string
    {
        return 'Notifications';
    }
}
