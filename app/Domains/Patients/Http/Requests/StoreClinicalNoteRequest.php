<?php

namespace App\Domains\Patients\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class StoreClinicalNoteRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'note' => ['required', 'string'],
        ];
    }
}
