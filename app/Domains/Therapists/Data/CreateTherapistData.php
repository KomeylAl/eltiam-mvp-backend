<?php

namespace App\Domains\Therapists\Data;

use App\Shared\Data\AbstractData;

readonly class CreateTherapistData extends AbstractData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $password,
        public string $phone,
        public int $organizationId,
        public ?string $specialization = null,
        public ?string $licenseNumber = null,
        public ?string $biography = null,
        public ?string $avatar = null,
        public bool $isActive = true,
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
            specialization: $attributes['specialization'] ?? null,
            licenseNumber: $attributes['license_number'] ?? null,
            biography: $attributes['biography'] ?? null,
            avatar: $attributes['avatar'] ?? null,
            isActive: $attributes['is_active'] ?? true,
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
