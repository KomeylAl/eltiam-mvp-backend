<?php

namespace App\Domains\Therapists\Data;

use App\Shared\Data\AbstractData;

readonly class UpdateTherapistData extends AbstractData
{
    public function __construct(
        public ?string $specialization = null,
        public ?string $licenseNumber = null,
        public ?string $biography = null,
        public ?string $avatar = null,
        public ?bool $isActive = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            specialization: $attributes['specialization'] ?? null,
            licenseNumber: $attributes['license_number'] ?? null,
            biography: $attributes['biography'] ?? null,
            avatar: $attributes['avatar'] ?? null,
            isActive: $attributes['is_active'] ?? null,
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
