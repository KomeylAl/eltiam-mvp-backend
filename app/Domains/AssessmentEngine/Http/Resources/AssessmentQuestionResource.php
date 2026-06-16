<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AssessmentQuestion */
class AssessmentQuestionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'template_id' => $this->template_id,
            'title' => $this->title,
            'description' => $this->description,
            'question_type' => $this->question_type?->value,
            'display_order' => $this->display_order,
            'is_required' => $this->is_required,
            'risk_weight' => $this->risk_weight,
            'intervention_trigger_enabled' => $this->intervention_trigger_enabled,
            'intervention_trigger_threshold' => $this->intervention_trigger_threshold,
            'options' => AssessmentOptionResource::collection($this->whenLoaded('options')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
