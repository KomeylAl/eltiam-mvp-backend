<?php

namespace App\Domains\AssessmentEngine\Data;

readonly class SubmitAssessmentAnswerData
{
    /**
     * @param  list<int>|null  $optionIds
     */
    public static function fromArray(array $payload): self
    {
        $optionIds = null;

        if (isset($payload['option_ids']) && is_array($payload['option_ids'])) {
            $optionIds = array_map(intval(...), $payload['option_ids']);
        }

        return new self(
            questionId: (int) $payload['question_id'],
            optionId: isset($payload['option_id']) ? (int) $payload['option_id'] : null,
            optionIds: $optionIds,
            answerText: isset($payload['answer_text']) ? (string) $payload['answer_text'] : null,
            answerNumber: isset($payload['answer_number']) ? (float) $payload['answer_number'] : null,
        );
    }

    /**
     * @param  list<int>|null  $optionIds
     */
    public function __construct(
        public int $questionId,
        public ?int $optionId = null,
        public ?array $optionIds = null,
        public ?string $answerText = null,
        public ?float $answerNumber = null,
    ) {}
}
