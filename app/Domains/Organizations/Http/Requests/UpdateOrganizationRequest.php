<?php

namespace App\Domains\Organizations\Http\Requests;

use App\Domains\Organizations\Data\OrganizationStatus;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganizationRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organizationId = $this->route('organization')?->id;

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', Rule::unique('organizations', 'slug')->ignore($organizationId)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'string', 'max:2048'],
            'status' => ['sometimes', Rule::enum(OrganizationStatus::class)],
            'owner_user_id' => ['sometimes', 'integer', 'exists:users,id'],
        ];
    }
}
