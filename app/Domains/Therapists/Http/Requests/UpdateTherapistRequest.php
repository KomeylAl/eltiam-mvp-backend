<?php

namespace App\Domains\Therapists\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UpdateTherapistRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'specialization' => ['sometimes', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
