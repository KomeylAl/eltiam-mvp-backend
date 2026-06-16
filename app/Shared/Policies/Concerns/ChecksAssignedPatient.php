<?php

namespace App\Shared\Policies\Concerns;

trait ChecksAssignedPatient
{
    /**
     * Assignment validation will be implemented when the Therapists domain is built.
     */
    protected function isAssignedToPatient(int $patientId): bool
    {
        return false;
    }
}
