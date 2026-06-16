<?php

namespace App\Domains\Patients\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UpdateEmergencyContactRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['sometimes', 'string', 'max:255'],
            'relationship' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'string', 'max:30'],
            'priority' => ['sometimes', 'integer', 'min:1', 'max:10'],
        ];
    }
}
