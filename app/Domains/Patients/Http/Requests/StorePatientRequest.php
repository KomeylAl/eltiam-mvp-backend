<?php

namespace App\Domains\Patients\Http\Requests;

use App\Domains\Patients\Data\EmergencyStatus;
use App\Domains\Patients\Data\Gender;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'national_id' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'emergency_status' => ['sometimes', Rule::enum(EmergencyStatus::class)],
            'onboarding_completed' => ['sometimes', 'boolean'],
        ];
    }
}
