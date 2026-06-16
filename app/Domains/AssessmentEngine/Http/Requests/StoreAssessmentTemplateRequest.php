<?php

namespace App\Domains\AssessmentEngine\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class StoreAssessmentTemplateRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'organization_id' => ['sometimes', 'integer', 'exists:organizations,id'],
            'therapist_profile_id' => ['sometimes', 'integer', 'exists:therapist_profiles,id'],
        ];
    }
}
