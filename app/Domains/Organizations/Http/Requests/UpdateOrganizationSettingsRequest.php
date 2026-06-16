<?php

namespace App\Domains\Organizations\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UpdateOrganizationSettingsRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'timezone' => ['sometimes', 'string', 'max:64'],
            'language' => ['sometimes', 'string', 'max:10'],
            'notification_preferences' => ['sometimes', 'array'],
        ];
    }
}
