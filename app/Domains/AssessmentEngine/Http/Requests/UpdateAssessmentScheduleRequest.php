<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UpdateAssessmentScheduleRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'start_hour' => ['sometimes', 'integer', 'min:0', 'max:23'],
            'end_hour' => ['sometimes', 'integer', 'min:0', 'max:23'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
