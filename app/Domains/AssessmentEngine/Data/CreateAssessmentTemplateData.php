<?php

namespace App\Domains\AssessmentEngine\Data;

readonly class CreateAssessmentTemplateData
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            organizationId: (int) $payload['organization_id'],
            therapistProfileId: (int) $payload['therapist_profile_id'],
            name: (string) $payload['name'],
            description: isset($payload['description']) ? (string) $payload['description'] : null,
            isActive: (bool) ($payload['is_active'] ?? true),
        );
    }

    public function __construct(
        public int $organizationId,
        public int $therapistProfileId,
        public string $name,
        public ?string $description,
        public bool $isActive = true,
    ) {}
}
