<?php

namespace App\Domains\AssessmentEngine\Http\Resources;

use App\Domains\AssessmentEngine\Models\AssessmentAnswer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AssessmentAnswer */
class AssessmentAnswerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'session_id' => $this->session_id,
            'question_id' => $this->question_id,
            'option_id' => $this->option_id,
            'answer_text' => $this->answer_text,
            'answer_number' => $this->answer_number,
            'risk_score' => $this->risk_score,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
