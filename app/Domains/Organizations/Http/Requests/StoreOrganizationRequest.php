<?php

namespace App\Domains\Organizations\Http\Requests;

use App\Domains\Organizations\Data\OrganizationStatus;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class StoreOrganizationRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('organizations', 'slug')],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'string', 'max:2048'],
            'status' => ['sometimes', Rule::enum(OrganizationStatus::class)],
            'owner_user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'timezone' => ['sometimes', 'string', 'max:64'],
            'language' => ['sometimes', 'string', 'max:10'],
            'notification_preferences' => ['sometimes', 'array'],
        ];
    }
}
