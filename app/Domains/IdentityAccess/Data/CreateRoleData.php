<?php

namespace App\Domains\IdentityAccess\Data;

use App\Shared\Data\AbstractData;

readonly class CreateRoleData extends AbstractData
{
    public function __construct(
        public string $name,
        /** @var list<string> */
        public array $permissions = [],
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            name: $attributes['name'],
            permissions: $attributes['permissions'] ?? [],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'permissions' => $this->permissions,
        ];
    }
}
