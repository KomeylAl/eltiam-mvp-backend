<?php

namespace App\Domains\Therapists\Http\Resources;

use App\Domains\Therapists\Models\TherapistProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** @mixin TherapistProfile */
class TherapistResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'organization_id' => $this->organization_id,
            'specialization' => $this->specialization,
            'license_number' => $this->license_number,
            'biography' => $this->biography,
            'avatar' => $this->resolveAvatarUrl(),
            'is_active' => $this->is_active,
            'user' => $this->whenLoaded('user', fn (): array => [
                'id' => $this->user->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    private function resolveAvatarUrl(): ?string
    {
        if ($this->avatar === null) {
            return null;
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        $disk = (string) config('eltiam.therapist.avatar_disk', 'public');

        return Storage::disk($disk)->url($this->avatar);
    }
}
