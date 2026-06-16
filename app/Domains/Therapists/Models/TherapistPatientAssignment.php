<?php

namespace App\Domains\Therapists\Models;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\TherapistPatientAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'therapist_profile_id',
    'patient_profile_id',
    'organization_id',
    'assigned_by',
    'assigned_at',
    'revoked_at',
])]
class TherapistPatientAssignment extends OrganizationScopedModel
{
    /** @use HasFactory<TherapistPatientAssignmentFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'assignment created',
                'updated' => 'assignment removed',
                'deleted' => 'assignment removed',
                default => "assignment {$eventName}",
            });
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null;
    }

    /**
     * @return BelongsTo<TherapistProfile, $this>
     */
    public function therapistProfile(): BelongsTo
    {
        return $this->belongsTo(TherapistProfile::class);
    }

    /**
     * @return BelongsTo<PatientProfile, $this>
     */
    public function patientProfile(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    protected static function newFactory(): TherapistPatientAssignmentFactory
    {
        return TherapistPatientAssignmentFactory::new();
    }
}
