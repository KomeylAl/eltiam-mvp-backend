<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Shared\Services\AbstractService;
use Illuminate\Validation\ValidationException;

class AssessmentScheduleService extends AbstractService
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(AssessmentTemplate $template, array $attributes): AssessmentSchedule
    {
        $this->validateHours($attributes);

        return AssessmentSchedule::query()->create([
            'organization_id' => $template->organization_id,
            'template_id' => $template->id,
            'title' => $attributes['title'],
            'start_hour' => (int) $attributes['start_hour'],
            'end_hour' => (int) $attributes['end_hour'],
            'is_active' => $attributes['is_active'] ?? true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(AssessmentSchedule $schedule, array $attributes): AssessmentSchedule
    {
        if (isset($attributes['start_hour'], $attributes['end_hour'])) {
            $this->validateHours($attributes);
        }

        $payload = array_filter([
            'title' => $attributes['title'] ?? null,
            'start_hour' => $attributes['start_hour'] ?? null,
            'end_hour' => $attributes['end_hour'] ?? null,
            'is_active' => $attributes['is_active'] ?? null,
        ], fn (mixed $value): bool => $value !== null);

        if ($payload !== []) {
            $schedule->update($payload);
        }

        return $schedule->fresh(['template']);
    }

    public function delete(AssessmentSchedule $schedule): void
    {
        $schedule->delete();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function validateHours(array $attributes): void
    {
        $start = (int) $attributes['start_hour'];
        $end = (int) $attributes['end_hour'];

        if ($start < 0 || $start > 23 || $end < 0 || $end > 23) {
            throw ValidationException::withMessages([
                'start_hour' => ['Hours must be between 0 and 23.'],
            ]);
        }

        if ($start === $end) {
            throw ValidationException::withMessages([
                'end_hour' => ['End hour must differ from start hour.'],
            ]);
        }
    }
}
