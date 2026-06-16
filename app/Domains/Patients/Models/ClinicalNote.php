<?php

namespace App\Domains\Patients\Models;

use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\ClinicalNoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'patient_profile_id',
    'therapist_profile_id',
    'organization_id',
    'note',
])]
class ClinicalNote extends OrganizationScopedModel
{
    /** @use HasFactory<ClinicalNoteFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'note created',
                'updated' => 'note updated',
                'deleted' => 'note deleted',
                default => "note {$eventName}",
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
     * @return BelongsTo<TherapistProfile, $this>
     */
    public function therapistProfile(): BelongsTo
    {
        return $this->belongsTo(TherapistProfile::class);
    }

    protected static function newFactory(): ClinicalNoteFactory
    {
        return ClinicalNoteFactory::new();
    }
}
