<?php

namespace App\Domains\Organizations\Data;

use App\Shared\Data\AbstractData;

readonly class UpdateOrganizationSettingsData extends AbstractData
{
    public function __construct(
        public ?string $timezone = null,
        public ?string $language = null,
        /** @var array<string, mixed>|null */
        public ?array $notificationPreferences = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            timezone: $attributes['timezone'] ?? null,
            language: $attributes['language'] ?? null,
            notificationPreferences: $attributes['notification_preferences'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'timezone' => $this->timezone,
            'language' => $this->language,
            'notification_preferences' => $this->notificationPreferences,
        ], fn (mixed $value): bool => $value !== null);
    }
}
