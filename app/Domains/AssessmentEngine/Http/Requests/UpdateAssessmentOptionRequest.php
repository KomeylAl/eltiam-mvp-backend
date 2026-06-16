<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UpdateAssessmentOptionRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['sometimes', 'string', 'max:255'],
            'value' => ['sometimes', 'string', 'max:255'],
            'display_order' => ['sometimes', 'integer', 'min:0'],
            'risk_score' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
