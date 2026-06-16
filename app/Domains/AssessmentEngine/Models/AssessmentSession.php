<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Domains\AssessmentEngine\Data\CompletionStatus;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'organization_id',
    'patient_profile_id',
    'template_id',
    'schedule_id',
    'patient_assessment_assignment_id',
    'session_date',
    'submitted_at',
    'completion_status',
    'total_risk_score',
])]
class AssessmentSession extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentSessionFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'submitted_at' => 'datetime',
            'completion_status' => CompletionStatus::class,
            'total_risk_score' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'session submitted',
                'updated' => 'session updated',
                default => "session {$eventName}",
            });
    }

    /**
     * @return BelongsTo<PatientProfile, $this>
     */
    public function patientProfile(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class);
    }

    /**
     * @return BelongsTo<AssessmentTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(AssessmentTemplate::class, 'template_id');
    }

    /**
     * @return BelongsTo<AssessmentSchedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(AssessmentSchedule::class, 'schedule_id');
    }

    /**
     * @return BelongsTo<PatientAssessmentAssignment, $this>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PatientAssessmentAssignment::class, 'patient_assessment_assignment_id');
    }

    /**
     * @return HasMany<AssessmentAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class, 'session_id');
    }

    protected static function newFactory(): AssessmentSessionFactory
    {
        return AssessmentSessionFactory::new();
    }
}
