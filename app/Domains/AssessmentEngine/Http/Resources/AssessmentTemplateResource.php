<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AssessmentTemplate */
class AssessmentTemplateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'therapist_profile_id' => $this->therapist_profile_id,
            'root_template_id' => $this->root_template_id,
            'version' => $this->version,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'questions' => AssessmentQuestionResource::collection($this->whenLoaded('questions')),
            'schedules' => AssessmentScheduleResource::collection($this->whenLoaded('schedules')),
            'therapist' => $this->whenLoaded('therapistProfile', fn (): array => [
                'id' => $this->therapistProfile->id,
                'user' => $this->therapistProfile->relationLoaded('user') ? [
                    'id' => $this->therapistProfile->user->id,
                    'first_name' => $this->therapistProfile->user->first_name,
                    'last_name' => $this->therapistProfile->user->last_name,
                ] : null,
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
