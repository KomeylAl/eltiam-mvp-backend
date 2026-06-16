<?php

namespace App\Domains\Organizations\Data;

use App\Shared\Data\AbstractData;

readonly class AddOrganizationMemberData extends AbstractData
{
    public function __construct(
        public int $userId,
        public string $roleInOrganization,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            userId: (int) $attributes['user_id'],
            roleInOrganization: $attributes['role_in_organization'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'role_in_organization' => $this->roleInOrganization,
        ];
    }
}
