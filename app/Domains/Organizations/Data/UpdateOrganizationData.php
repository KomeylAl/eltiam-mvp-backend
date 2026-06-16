<?php

namespace App\Domains\Organizations\Data;

use App\Shared\Data\AbstractData;

readonly class UpdateOrganizationData extends AbstractData
{
    public function __construct(
        public ?string $name = null,
        public ?string $slug = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $logo = null,
        public ?OrganizationStatus $status = null,
        public ?int $ownerUserId = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            name: $attributes['name'] ?? null,
            slug: $attributes['slug'] ?? null,
            email: $attributes['email'] ?? null,
            phone: $attributes['phone'] ?? null,
            address: $attributes['address'] ?? null,
            logo: $attributes['logo'] ?? null,
            status: isset($attributes['status'])
                ? OrganizationStatus::from($attributes['status'])
                : null,
            ownerUserId: isset($attributes['owner_user_id']) ? (int) $attributes['owner_user_id'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'slug' => $this->slug,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'logo' => $this->logo,
            'status' => $this->status?->value,
            'owner_user_id' => $this->ownerUserId,
        ], fn (mixed $value): bool => $value !== null);
    }
}
