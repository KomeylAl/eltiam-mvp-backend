<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class AssignAssessmentTemplateRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'patient_profile_id' => ['required', 'integer', 'exists:patient_profiles,id'],
            'template_id' => ['required', 'integer', 'exists:assessment_templates,id'],
        ];
    }
}
