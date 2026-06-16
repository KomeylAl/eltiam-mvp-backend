<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Shared\Services\AbstractService;

class AssessmentOptionService extends AbstractService
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(AssessmentQuestion $question, array $attributes): AssessmentOption
    {
        return AssessmentOption::query()->create([
            'organization_id' => $question->organization_id,
            'question_id' => $question->id,
            'label' => $attributes['label'],
            'value' => $attributes['value'],
            'display_order' => $attributes['display_order'] ?? 0,
            'risk_score' => $attributes['risk_score'] ?? 0,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(AssessmentOption $option, array $attributes): AssessmentOption
    {
        $payload = array_filter([
            'label' => $attributes['label'] ?? null,
            'value' => $attributes['value'] ?? null,
            'display_order' => $attributes['display_order'] ?? null,
            'risk_score' => $attributes['risk_score'] ?? null,
        ], fn (mixed $value): bool => $value !== null);

        if ($payload !== []) {
            $option->update($payload);
        }

        return $option->fresh(['question']);
    }

    public function delete(AssessmentOption $option): void
    {
        $option->delete();
    }
}
