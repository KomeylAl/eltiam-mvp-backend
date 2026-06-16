<?php

namespace App\Domains\AssessmentEngine\Models;

use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\AssessmentTemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'organization_id',
    'therapist_profile_id',
    'root_template_id',
    'version',
    'name',
    'description',
    'is_active',
])]
class AssessmentTemplate extends OrganizationScopedModel
{
    /** @use HasFactory<AssessmentTemplateFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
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
                'created' => 'template created',
                'updated' => 'template updated',
                'deleted' => 'template deleted',
                default => "template {$eventName}",
            });
    }

    /**
     * @return BelongsTo<TherapistProfile, $this>
     */
    public function therapistProfile(): BelongsTo
    {
        return $this->belongsTo(TherapistProfile::class);
    }

    /**
     * @return BelongsTo<AssessmentTemplate, $this>
     */
    public function rootTemplate(): BelongsTo
    {
        return $this->belongsTo(self::class, 'root_template_id');
    }

    /**
     * @return HasMany<AssessmentQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class, 'template_id')->orderBy('display_order');
    }

    /**
     * @return HasMany<AssessmentSchedule, $this>
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(AssessmentSchedule::class, 'template_id')->orderBy('start_hour');
    }

    /**
     * @return HasMany<PatientAssessmentAssignment, $this>
     */
    public function patientAssignments(): HasMany
    {
        return $this->hasMany(PatientAssessmentAssignment::class, 'template_id');
    }

    /**
     * @return HasMany<AssessmentSession, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class, 'template_id');
    }

    protected static function newFactory(): AssessmentTemplateFactory
    {
        return AssessmentTemplateFactory::new();
    }
}
