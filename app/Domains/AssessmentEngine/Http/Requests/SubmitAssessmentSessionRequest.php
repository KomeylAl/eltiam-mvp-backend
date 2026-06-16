<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class SubmitAssessmentSessionRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'assignment_id' => ['required', 'integer', 'exists:patient_assessment_assignments,id'],
            'template_id' => ['required', 'integer', 'exists:assessment_templates,id'],
            'schedule_id' => ['nullable', 'integer', 'exists:assessment_schedules,id'],
            'session_date' => ['required', 'date'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'exists:assessment_questions,id'],
            'answers.*.option_id' => ['nullable', 'integer', 'exists:assessment_options,id'],
            'answers.*.option_ids' => ['nullable', 'array'],
            'answers.*.option_ids.*' => ['integer', 'exists:assessment_options,id'],
            'answers.*.answer_text' => ['nullable', 'string'],
            'answers.*.answer_number' => ['nullable', 'numeric'],
        ];
    }
}
