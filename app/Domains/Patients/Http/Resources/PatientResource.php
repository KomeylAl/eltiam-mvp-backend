<?php

namespace App\Domains\Patients\Http\Resources;

use App\Domains\Patients\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PatientProfile */
class PatientResource extends JsonResource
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
            'therapist_id' => $this->therapist_id,
            'national_id' => $this->national_id,
            'birth_date' => $this->birth_date?->toDateString(),
            'gender' => $this->gender?->value,
            'emergency_status' => $this->emergency_status->value,
            'onboarding_completed' => $this->onboarding_completed,
            'user' => $this->whenLoaded('user', fn (): array => [
                'id' => $this->user->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ]),
            'primary_therapist' => TherapistSummaryResource::make($this->whenLoaded('primaryTherapist')),
            'emergency_contacts' => EmergencyContactResource::collection($this->whenLoaded('emergencyContacts')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
