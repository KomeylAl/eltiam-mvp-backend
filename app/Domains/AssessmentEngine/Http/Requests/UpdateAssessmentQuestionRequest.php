<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class UpdateAssessmentQuestionRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'question_type' => ['sometimes', Rule::enum(QuestionType::class)],
            'display_order' => ['sometimes', 'integer', 'min:0'],
            'is_required' => ['sometimes', 'boolean'],
            'risk_weight' => ['sometimes', 'integer', 'min:1'],
            'intervention_trigger_enabled' => ['sometimes', 'boolean'],
            'intervention_trigger_threshold' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
