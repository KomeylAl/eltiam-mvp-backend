<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'organization_id',
    'template_id',
    'title',
    'description',
    'question_type',
    'display_order',
    'is_required',
    'risk_weight',
    'intervention_trigger_enabled',
    'intervention_trigger_threshold',
])]
class AssessmentQuestion extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentQuestionFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_type' => QuestionType::class,
            'display_order' => 'integer',
            'is_required' => 'boolean',
            'risk_weight' => 'integer',
            'intervention_trigger_enabled' => 'boolean',
            'intervention_trigger_threshold' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'question created',
                'updated' => 'question updated',
                'deleted' => 'question deleted',
                default => "question {$eventName}",
            });
    }

    /**
     * @return BelongsTo<AssessmentTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(AssessmentTemplate::class, 'template_id');
    }

    /**
     * @return HasMany<AssessmentOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(AssessmentOption::class, 'question_id')->orderBy('display_order');
    }

    protected static function newFactory(): AssessmentQuestionFactory
    {
        return AssessmentQuestionFactory::new();
    }
}
