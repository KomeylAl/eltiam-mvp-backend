<?php

namespace App\Domains\Organizations\Http\Requests;

use App\Shared\Enums\Role;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class StoreOrganizationMemberRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'role_in_organization' => [
                'required',
                'string',
                Rule::in([
                    Role::OrganizationAdmin->value,
                    Role::Therapist->value,
                    Role::Patient->value,
                ]),
            ],
        ];
    }
}
