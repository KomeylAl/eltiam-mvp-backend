<?php

namespace App\Domains\Organizations\Data;

use App\Shared\Data\AbstractData;
use Carbon\CarbonInterface;

readonly class UpdateSubscriptionData extends AbstractData
{
    public function __construct(
        public ?string $planName = null,
        public ?SubscriptionStatus $status = null,
        public ?CarbonInterface $startsAt = null,
        public ?CarbonInterface $expiresAt = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): static
    {
        return new self(
            planName: $attributes['plan_name'] ?? null,
            status: isset($attributes['status'])
                ? SubscriptionStatus::from($attributes['status'])
                : null,
            startsAt: isset($attributes['starts_at'])
                ? \Carbon\Carbon::parse($attributes['starts_at'])
                : null,
            expiresAt: array_key_exists('expires_at', $attributes) && $attributes['expires_at'] !== null
                ? \Carbon\Carbon::parse($attributes['expires_at'])
                : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'plan_name' => $this->planName,
            'status' => $this->status?->value,
            'starts_at' => $this->startsAt,
            'expires_at' => $this->expiresAt,
        ], fn (mixed $value): bool => $value !== null);
    }
}
