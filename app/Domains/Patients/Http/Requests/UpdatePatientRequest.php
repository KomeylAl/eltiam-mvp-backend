<?php

namespace App\Domains\Patients\Http\Requests;

use App\Domains\Patients\Data\EmergencyStatus;
use App\Domains\Patients\Data\Gender;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'national_id' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'emergency_status' => ['sometimes', Rule::enum(EmergencyStatus::class)],
            'onboarding_completed' => ['sometimes', 'boolean'],
            'therapist_id' => ['nullable', 'integer', 'exists:therapist_profiles,id'],
        ];
    }
}
