<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MobileAssessmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array<string, mixed> $payload */
        $payload = $this->resource;

        return [
            'assignment' => PatientAssessmentAssignmentResource::make($payload['assignment']),
            'template' => AssessmentTemplateResource::make($payload['template']),
            'questions' => AssessmentQuestionResource::collection($payload['questions']),
            'schedules' => AssessmentScheduleResource::collection($payload['schedules']),
            'active_schedule' => isset($payload['active_schedule']) && $payload['active_schedule'] !== null
                ? AssessmentScheduleResource::make($payload['active_schedule'])
                : null,
        ];
    }
}
