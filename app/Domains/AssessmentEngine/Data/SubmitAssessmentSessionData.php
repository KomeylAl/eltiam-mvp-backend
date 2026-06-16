<?php

namespace App\Domains\AssessmentEngine\Data;

readonly class SubmitAssessmentSessionData
{
    /**
     * @param  list<SubmitAssessmentAnswerData>  $answers
     */
    public static function fromArray(array $payload): self
    {
        $answers = array_map(
            fn (array $answer): SubmitAssessmentAnswerData => SubmitAssessmentAnswerData::fromArray($answer),
            $payload['answers'] ?? [],
        );

        return new self(
            assignmentId: (int) $payload['assignment_id'],
            templateId: (int) $payload['template_id'],
            scheduleId: isset($payload['schedule_id']) ? (int) $payload['schedule_id'] : null,
            sessionDate: (string) $payload['session_date'],
            answers: $answers,
        );
    }

    /**
     * @param  list<SubmitAssessmentAnswerData>  $answers
     */
    public function __construct(
        public int $assignmentId,
        public int $templateId,
        public ?int $scheduleId,
        public string $sessionDate,
        public array $answers,
    ) {}
}
