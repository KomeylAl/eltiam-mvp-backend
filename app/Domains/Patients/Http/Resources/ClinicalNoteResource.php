<?php

namespace App\Domains\Patients\Http\Resources;

use App\Domains\Patients\Models\ClinicalNote;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ClinicalNote */
class ClinicalNoteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_profile_id' => $this->patient_profile_id,
            'therapist_profile_id' => $this->therapist_profile_id,
            'note' => $this->note,
            'therapist' => TherapistSummaryResource::make($this->whenLoaded('therapistProfile')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
