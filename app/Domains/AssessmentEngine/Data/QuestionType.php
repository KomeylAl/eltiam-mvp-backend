<?php

namespace App\Domains\AssessmentEngine\Data;

enum QuestionType: string
{
    case SingleChoice = 'single_choice';
    case MultipleChoice = 'multiple_choice';
    case Text = 'text';
    case Number = 'number';
}
