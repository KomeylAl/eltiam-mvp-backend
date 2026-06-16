<?php

namespace App\Domains\Organizations\Http\Requests;

use App\Domains\Organizations\Data\SubscriptionStatus;
use App\Shared\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;

class UpdateSubscriptionRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plan_name' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', Rule::enum(SubscriptionStatus::class)],
            'starts_at' => ['sometimes', 'date'],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}
