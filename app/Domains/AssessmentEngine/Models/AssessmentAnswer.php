<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentAnswerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'organization_id',
    'session_id',
    'question_id',
    'option_id',
    'answer_text',
    'answer_number',
    'risk_score',
])]
class AssessmentAnswer extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentAnswerFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answer_number' => 'decimal:4',
            'risk_score' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<AssessmentSession, $this>
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(AssessmentSession::class, 'session_id');
    }

    /**
     * @return BelongsTo<AssessmentQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestion::class, 'question_id');
    }

    /**
     * @return BelongsTo<AssessmentOption, $this>
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(AssessmentOption::class, 'option_id');
    }

    protected static function newFactory(): AssessmentAnswerFactory
    {
        return AssessmentAnswerFactory::new();
    }
}
