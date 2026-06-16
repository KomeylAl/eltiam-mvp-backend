<?php

namespace App\Domains\IdentityAccess\Data;

use App\Shared\Data\AbstractData;

readonly class UpdateUserData extends AbstractData
{
    public function __construct(
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?string $phone = null,
        public ?bool $isActive = null,
        /** @var list<string>|null */
        public ?array $roles = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            firstName: $attributes['first_name'] ?? null,
            lastName: $attributes['last_name'] ?? null,
            email: $attributes['email'] ?? null,
            password: $attributes['password'] ?? null,
            phone: array_key_exists('phone', $attributes) ? $attributes['phone'] : null,
            isActive: $attributes['is_active'] ?? null,
            roles: $attributes['roles'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
            'is_active' => $this->isActive,
            'roles' => $this->roles,
        ], fn (mixed $value): bool => $value !== null);
    }
}
