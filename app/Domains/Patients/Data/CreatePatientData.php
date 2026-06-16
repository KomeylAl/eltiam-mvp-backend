<?php

namespace App\Domains\Patients\Data;

use App\Shared\Data\AbstractData;

readonly class CreatePatientData extends AbstractData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $password,
        public string $phone,
        public int $organizationId,
        public ?string $nationalId = null,
        public ?string $birthDate = null,
        public ?Gender $gender = null,
        public EmergencyStatus $emergencyStatus = EmergencyStatus::Stable,
        public bool $onboardingCompleted = false,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            firstName: $attributes['first_name'],
            lastName: $attributes['last_name'],
            email: $attributes['email'],
            password: $attributes['password'],
            phone: $attributes['phone'],
            organizationId: (int) $attributes['organization_id'],
            nationalId: $attributes['national_id'] ?? null,
            birthDate: $attributes['birth_date'] ?? null,
            gender: isset($attributes['gender']) ? Gender::from($attributes['gender']) : null,
            emergencyStatus: isset($attributes['emergency_status'])
                ? EmergencyStatus::from($attributes['emergency_status'])
                : EmergencyStatus::Stable,
            onboardingCompleted: $attributes['onboarding_completed'] ?? false,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
