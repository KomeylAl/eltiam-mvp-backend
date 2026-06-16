<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentScheduleFactory;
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
    'start_hour',
    'end_hour',
    'is_active',
])]
class AssessmentSchedule extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentScheduleFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_hour' => 'integer',
            'end_hour' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'schedule created',
                'updated' => 'schedule updated',
                'deleted' => 'schedule deleted',
                default => "schedule {$eventName}",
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
     * @return HasMany<AssessmentSession, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class, 'schedule_id');
    }

    public function isActiveAtHour(int $hour): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->start_hour <= $this->end_hour) {
            return $hour >= $this->start_hour && $hour < $this->end_hour;
        }

        return $hour >= $this->start_hour || $hour < $this->end_hour;
    }

    protected static function newFactory(): AssessmentScheduleFactory
    {
        return AssessmentScheduleFactory::new();
    }
}
