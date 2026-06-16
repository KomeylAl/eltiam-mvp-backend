<?php

namespace App\Domains\Patients\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class AssignTherapistRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'therapist_id' => ['required', 'integer', 'exists:therapist_profiles,id'],
        ];
    }
}
