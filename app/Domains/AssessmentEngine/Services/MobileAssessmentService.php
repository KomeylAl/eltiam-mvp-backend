<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Services\AbstractService;
use Illuminate\Support\Collection;

class MobileAssessmentService extends AbstractService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function currentAssessments(PatientProfile $patient, ?int $hour = null): Collection
    {
        $hour ??= (int) now()->format('G');

        return PatientAssessmentAssignment::query()
            ->with([
                'template.questions.options',
                'template.schedules',
            ])
            ->where('patient_profile_id', $patient->id)
            ->where('is_active', true)
            ->whereHas('template', fn ($query) => $query->where('is_active', true))
            ->latest('assigned_at')
            ->get()
            ->map(function (PatientAssessmentAssignment $assignment) use ($hour): array {
                $template = $assignment->template;
                $activeSchedule = $template->schedules
                    ->first(fn (AssessmentSchedule $schedule): bool => $schedule->isActiveAtHour($hour));

                return [
                    'assignment' => $assignment,
                    'template' => $template,
                    'questions' => $template->questions,
                    'schedules' => $template->schedules,
                    'active_schedule' => $activeSchedule,
                ];
            });
    }
}
