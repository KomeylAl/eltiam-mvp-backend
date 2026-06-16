<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Data\CompletionStatus;
use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Shared\Services\AbstractService;
use Illuminate\Validation\ValidationException;

class AssessmentQuestionService extends AbstractService
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(AssessmentTemplate $template, array $attributes): AssessmentQuestion
    {
        $questionType = QuestionType::from((string) $attributes['question_type']);

        return AssessmentQuestion::query()->create([
            'organization_id' => $template->organization_id,
            'template_id' => $template->id,
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'question_type' => $questionType,
            'display_order' => $attributes['display_order'] ?? 0,
            'is_required' => $attributes['is_required'] ?? true,
            'risk_weight' => $attributes['risk_weight'] ?? 1,
            'intervention_trigger_enabled' => $attributes['intervention_trigger_enabled'] ?? false,
            'intervention_trigger_threshold' => $attributes['intervention_trigger_threshold'] ?? null,
        ])->load('options');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(AssessmentQuestion $question, array $attributes): AssessmentQuestion
    {
        $payload = array_filter([
            'title' => $attributes['title'] ?? null,
            'description' => array_key_exists('description', $attributes) ? $attributes['description'] : null,
            'question_type' => isset($attributes['question_type']) ? QuestionType::from((string) $attributes['question_type']) : null,
            'display_order' => $attributes['display_order'] ?? null,
            'is_required' => $attributes['is_required'] ?? null,
            'risk_weight' => $attributes['risk_weight'] ?? null,
            'intervention_trigger_enabled' => $attributes['intervention_trigger_enabled'] ?? null,
            'intervention_trigger_threshold' => array_key_exists('intervention_trigger_threshold', $attributes)
                ? $attributes['intervention_trigger_threshold']
                : null,
        ], fn (mixed $value): bool => $value !== null);

        if ($payload !== []) {
            $question->update($payload);
        }

        return $question->fresh(['options', 'template']);
    }

    public function delete(AssessmentQuestion $question): void
    {
        if ($question->template->sessions()->where('completion_status', CompletionStatus::Completed)->exists()) {
            throw ValidationException::withMessages([
                'question' => ['Cannot delete questions from templates with completed sessions. Create a new template version instead.'],
            ]);
        }

        $question->delete();
    }
}
