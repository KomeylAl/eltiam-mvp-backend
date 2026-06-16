<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\PatientAssessmentAssignmentFactory;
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
    'assigned_by',
    'assigned_at',
    'is_active',
])]
class PatientAssessmentAssignment extends OrganizationScopedModel
{
    /** @use HasFactory<PatientAssessmentAssignmentFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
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
                'created' => 'assessment assigned',
                'updated' => 'assessment assignment updated',
                'deleted' => 'assessment assignment removed',
                default => "assessment assignment {$eventName}",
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
     * @return BelongsTo<User, $this>
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * @return HasMany<AssessmentSession, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class, 'patient_assessment_assignment_id');
    }

    protected static function newFactory(): PatientAssessmentAssignmentFactory
    {
        return PatientAssessmentAssignmentFactory::new();
    }
}
