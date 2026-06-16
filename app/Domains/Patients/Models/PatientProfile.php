<?php

namespace App\Domains\Patients\Models;

use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Data\EmergencyStatus;
use App\Domains\Patients\Data\Gender;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\PatientProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'user_id',
    'organization_id',
    'therapist_id',
    'national_id',
    'birth_date',
    'gender',
    'emergency_status',
    'onboarding_completed',
])]
class PatientProfile extends OrganizationScopedModel
{
    /** @use HasFactory<PatientProfileFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gender' => Gender::class,
            'emergency_status' => EmergencyStatus::class,
            'onboarding_completed' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'patient created',
                'updated' => 'patient updated',
                'deleted' => 'patient deleted',
                default => "patient {$eventName}",
            });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<TherapistProfile, $this>
     */
    public function primaryTherapist(): BelongsTo
    {
        return $this->belongsTo(TherapistProfile::class, 'therapist_id');
    }

    /**
     * @return HasMany<TherapistPatientAssignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(TherapistPatientAssignment::class);
    }

    /**
     * @return BelongsToMany<TherapistProfile, $this>
     */
    public function therapists(): BelongsToMany
    {
        return $this->belongsToMany(TherapistProfile::class, 'therapist_patient_assignments', 'patient_profile_id', 'therapist_profile_id')
            ->withPivot(['assigned_by', 'assigned_at', 'revoked_at'])
            ->wherePivotNull('revoked_at')
            ->withTimestamps();
    }

    /**
     * @return HasMany<ClinicalNote, $this>
     */
    public function clinicalNotes(): HasMany
    {
        return $this->hasMany(ClinicalNote::class);
    }

    /**
     * @return HasMany<EmergencyContact, $this>
     */
    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmergencyContact::class);
    }

    /**
     * @return HasMany<PatientAssessmentAssignment, $this>
     */
    public function assessmentAssignments(): HasMany
    {
        return $this->hasMany(PatientAssessmentAssignment::class);
    }

    /**
     * @return HasMany<AssessmentSession, $this>
     */
    public function assessmentSessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class);
    }

    protected static function newFactory(): PatientProfileFactory
    {
        return PatientProfileFactory::new();
    }
}
