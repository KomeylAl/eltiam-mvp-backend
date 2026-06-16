<?php

namespace App\Domains\Patients\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class StoreEmergencyContactRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'relationship' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'priority' => ['sometimes', 'integer', 'min:1', 'max:10'],
        ];
    }
}
