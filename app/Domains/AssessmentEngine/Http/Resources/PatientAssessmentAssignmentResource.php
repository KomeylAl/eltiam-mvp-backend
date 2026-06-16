<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PatientAssessmentAssignment */
class PatientAssessmentAssignmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_profile_id' => $this->patient_profile_id,
            'template_id' => $this->template_id,
            'assigned_by' => $this->assigned_by,
            'assigned_at' => $this->assigned_at?->toISOString(),
            'is_active' => $this->is_active,
            'template' => AssessmentTemplateResource::make($this->whenLoaded('template')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
