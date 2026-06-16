<?php

namespace App\Domains\Patients\Data;

use App\Shared\Data\AbstractData;

readonly class UpdatePatientData extends AbstractData
{
    public function __construct(
        public ?string $nationalId = null,
        public ?string $birthDate = null,
        public ?Gender $gender = null,
        public ?EmergencyStatus $emergencyStatus = null,
        public ?bool $onboardingCompleted = null,
        public ?int $therapistId = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            nationalId: $attributes['national_id'] ?? null,
            birthDate: $attributes['birth_date'] ?? null,
            gender: isset($attributes['gender']) ? Gender::from($attributes['gender']) : null,
            emergencyStatus: isset($attributes['emergency_status'])
                ? EmergencyStatus::from($attributes['emergency_status'])
                : null,
            onboardingCompleted: $attributes['onboarding_completed'] ?? null,
            therapistId: isset($attributes['therapist_id']) ? (int) $attributes['therapist_id'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn (mixed $value): bool => $value !== null);
    }
}
