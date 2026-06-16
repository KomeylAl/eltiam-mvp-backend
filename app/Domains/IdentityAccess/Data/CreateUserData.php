<?php

namespace App\Domains\IdentityAccess\Data;

use App\Shared\Data\AbstractData;

readonly class CreateUserData extends AbstractData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $password,
        public ?string $phone = null,
        public bool $isActive = true,
        /** @var list<string> */
        public array $roles = [],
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
            phone: $attributes['phone'] ?? null,
            isActive: $attributes['is_active'] ?? true,
            roles: $attributes['roles'] ?? [],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
            'is_active' => $this->isActive,
            'roles' => $this->roles,
        ];
    }
}
