<?php

namespace App\Domains\Patients\Services;

use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistPatientAssignment;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

class PatientTimelineService extends AbstractService
{
    public function paginate(PatientProfile $patient, int $perPage, int $page = 1): LengthAwarePaginator
    {
        $events = $this->build($patient);
        $total = $events->count();
        $items = $events->forPage($page, $perPage)->values();

        return new Paginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ],
        );
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function build(PatientProfile $patient): Collection
    {
        $events = collect();

        $profileActivities = Activity::query()
            ->where('subject_type', PatientProfile::class)
            ->where('subject_id', $patient->id)
            ->latest()
            ->get();

        foreach ($profileActivities as $activity) {
            $events->push([
                'type' => 'profile',
                'description' => $activity->description,
                'occurred_at' => $activity->created_at?->toISOString(),
            ]);
        }

        $assignments = TherapistPatientAssignment::withoutOrganizationScope()
            ->where('patient_profile_id', $patient->id)
            ->with('therapistProfile.user')
            ->latest('assigned_at')
            ->get();

        foreach ($assignments as $assignment) {
            $events->push([
                'type' => 'assignment',
                'description' => $assignment->revoked_at === null ? 'assignment created' : 'assignment removed',
                'therapist' => $assignment->therapistProfile?->user?->fullName(),
                'occurred_at' => ($assignment->revoked_at ?? $assignment->assigned_at)?->toISOString(),
            ]);
        }

        foreach ($patient->clinicalNotes()->withTrashed()->latest()->get() as $note) {
            $events->push([
                'type' => 'note',
                'description' => $note->trashed() ? 'note deleted' : 'note created',
                'occurred_at' => $note->created_at?->toISOString(),
            ]);
        }

        foreach ($patient->emergencyContacts()->latest()->get() as $contact) {
            $events->push([
                'type' => 'emergency_contact',
                'description' => 'emergency contact recorded',
                'occurred_at' => $contact->created_at?->toISOString(),
            ]);
        }

        return $events
            ->filter(fn (array $event): bool => $event['occurred_at'] !== null)
            ->sortByDesc('occurred_at')
            ->values();
    }
}
