<?php

namespace App\Domains\Therapists\Http\Requests;

use App\Shared\Http\Requests\ApiFormRequest;

class UploadTherapistAvatarRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxKb = (int) config('eltiam.therapist.avatar_max_kb', 2048);

        return [
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
        ];
    }
}
