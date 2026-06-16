<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class StoreAssessmentScheduleRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'start_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'end_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
