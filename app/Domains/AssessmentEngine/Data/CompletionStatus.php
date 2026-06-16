<?php

namespace App\Domains\AssessmentEngine\Data;

enum CompletionStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Missed = 'missed';
}
