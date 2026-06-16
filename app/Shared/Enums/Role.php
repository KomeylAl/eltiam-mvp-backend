<?php

namespace App\Shared\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case OrganizationAdmin = 'organization_admin';
    case Therapist = 'therapist';
    case Patient = 'patient';
}
