<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentOptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'organization_id',
    'question_id',
    'label',
    'value',
    'display_order',
    'risk_score',
])]
class AssessmentOption extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentOptionFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'risk_score' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'option created',
                'updated' => 'option updated',
                'deleted' => 'option deleted',
                default => "option {$eventName}",
            });
    }

    /**
     * @return BelongsTo<AssessmentQuestion, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestion::class, 'question_id');
    }

    protected static function newFactory(): AssessmentOptionFactory
    {
        return AssessmentOptionFactory::new();
    }
}
