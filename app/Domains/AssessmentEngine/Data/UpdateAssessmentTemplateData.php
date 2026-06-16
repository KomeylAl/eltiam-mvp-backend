<?php

namespace App\Domains\AssessmentEngine\Data;

readonly class UpdateAssessmentTemplateData
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            name: array_key_exists('name', $payload) ? (string) $payload['name'] : null,
            description: array_key_exists('description', $payload) ? $payload['description'] : null,
            isActive: array_key_exists('is_active', $payload) ? (bool) $payload['is_active'] : null,
        );
    }

    public function __construct(
        public ?string $name = null,
        public mixed $description = null,
        public ?bool $isActive = null,
    ) {}
}
