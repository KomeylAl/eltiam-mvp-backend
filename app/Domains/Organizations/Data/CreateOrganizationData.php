<?php

namespace App\Domains\Organizations\Data;

use App\Shared\Data\AbstractData;

readonly class CreateOrganizationData extends AbstractData
{
    public function __construct(
        public string $name,
        public ?string $slug = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $logo = null,
        public OrganizationStatus $status = OrganizationStatus::Active,
        public ?int $ownerUserId = null,
        public string $timezone = 'UTC',
        public string $language = 'en',
        /** @var array<string, mixed> */
        public array $notificationPreferences = [],
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            name: $attributes['name'],
            slug: $attributes['slug'] ?? null,
            email: $attributes['email'] ?? null,
            phone: $attributes['phone'] ?? null,
            address: $attributes['address'] ?? null,
            logo: $attributes['logo'] ?? null,
            status: isset($attributes['status'])
                ? OrganizationStatus::from($attributes['status'])
                : OrganizationStatus::Active,
            ownerUserId: isset($attributes['owner_user_id']) ? (int) $attributes['owner_user_id'] : null,
            timezone: $attributes['timezone'] ?? 'UTC',
            language: $attributes['language'] ?? 'en',
            notificationPreferences: $attributes['notification_preferences'] ?? [],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'logo' => $this->logo,
            'status' => $this->status->value,
            'owner_user_id' => $this->ownerUserId,
            'timezone' => $this->timezone,
            'language' => $this->language,
            'notification_preferences' => $this->notificationPreferences,
        ];
    }
}
