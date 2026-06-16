<?php

namespace App\Domains\IdentityAccess\Data;

use App\Shared\Data\AbstractData;

readonly class UpdateRoleData extends AbstractData
{
    public function __construct(
        public ?string $name = null,
        /** @var list<string>|null */
        public ?array $permissions = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            name: $attributes['name'] ?? null,
            permissions: $attributes['permissions'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'permissions' => $this->permissions,
        ], fn (mixed $value): bool => $value !== null);
    }
}
