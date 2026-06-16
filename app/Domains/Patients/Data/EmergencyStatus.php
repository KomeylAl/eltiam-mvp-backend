<?php

namespace App\Domains\Patients\Data;

enum EmergencyStatus: string
{
    case Stable = 'stable';
    case AtRisk = 'at_risk';
    case Crisis = 'crisis';
}
