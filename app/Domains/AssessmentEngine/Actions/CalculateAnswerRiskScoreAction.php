<?php

namespace App\Domains\AssessmentEngine\Actions;

use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;

class CalculateAnswerRiskScoreAction
{
    public function execute(
        AssessmentQuestion $question,
        ?AssessmentOption $option = null,
    ): int {
        if ($option === null) {
            return 0;
        }

        $baseScore = (int) $option->risk_score;

        return $baseScore * max(1, (int) $question->risk_weight);
    }

    public function supportsOption(QuestionType $type): bool
    {
        return in_array($type, [QuestionType::SingleChoice, QuestionType::MultipleChoice], true);
    }
}
