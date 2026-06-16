<?php

namespace App\Domains\Organizations\Data;

enum SubscriptionStatus: string
{
    case Trial = 'trial';
    case Active = 'active';
    case Expired = 'expired';
    case Suspended = 'suspended';

    /**
     * @return list<string>
     */
    public static function activeStatuses(): array
    {
        return [
            self::Trial->value,
            self::Active->value,
        ];
    }
}
