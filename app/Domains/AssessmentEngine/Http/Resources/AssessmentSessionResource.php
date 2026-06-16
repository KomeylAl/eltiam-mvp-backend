<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use App\Domains\AssessmentEngine\Models\AssessmentSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AssessmentSession */
class AssessmentSessionResource extends JsonResource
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
            'schedule_id' => $this->schedule_id,
            'patient_assessment_assignment_id' => $this->patient_assessment_assignment_id,
            'session_date' => $this->session_date?->toDateString(),
            'submitted_at' => $this->submitted_at?->toISOString(),
            'completion_status' => $this->completion_status?->value,
            'total_risk_score' => $this->total_risk_score,
            'answers' => AssessmentAnswerResource::collection($this->whenLoaded('answers')),
            'template' => AssessmentTemplateResource::make($this->whenLoaded('template')),
            'schedule' => AssessmentScheduleResource::make($this->whenLoaded('schedule')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
