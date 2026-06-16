<?php

namespace App\Domains\Therapists\Models;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\TherapistProfileFactory;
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
    'specialization',
    'license_number',
    'biography',
    'avatar',
    'is_active',
])]
class TherapistProfile extends OrganizationScopedModel
{
    /** @use HasFactory<TherapistProfileFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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
                'created' => 'therapist created',
                'updated' => 'therapist updated',
                'deleted' => 'therapist deleted',
                default => "therapist {$eventName}",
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
     * @return HasMany<TherapistPatientAssignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(TherapistPatientAssignment::class);
    }

    /**
     * @return BelongsToMany<PatientProfile, $this>
     */
    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(PatientProfile::class, 'therapist_patient_assignments', 'therapist_profile_id', 'patient_profile_id')
            ->withPivot(['assigned_by', 'assigned_at', 'revoked_at'])
            ->wherePivotNull('revoked_at')
            ->withTimestamps();
    }

    protected static function newFactory(): TherapistProfileFactory
    {
        return TherapistProfileFactory::new();
    }
}
