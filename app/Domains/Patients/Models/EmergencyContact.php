<?php

namespace App\Domains\Patients\Models;

use App\Shared\Models\OrganizationScopedModel;
use Database\Factories\EmergencyContactFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable([
    'patient_profile_id',
    'organization_id',
    'full_name',
    'relationship',
    'phone',
    'priority',
])]
class EmergencyContact extends OrganizationScopedModel
{
    /** @use HasFactory<EmergencyContactFactory> */
    use HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'emergency contact created',
                'updated' => 'emergency contact updated',
                'deleted' => 'emergency contact deleted',
                default => "emergency contact {$eventName}",
            });
    }

    /**
     * @return BelongsTo<PatientProfile, $this>
     */
    public function patientProfile(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class);
    }

    protected static function newFactory(): EmergencyContactFactory
    {
        return EmergencyContactFactory::new();
    }
}
