<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Http\Requests\StoreAssessmentScheduleRequest;
use App\Domains\AssessmentEngine\Http\Requests\UpdateAssessmentScheduleRequest;
use App\Domains\AssessmentEngine\Http\Resources\AssessmentScheduleResource;
use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Services\AssessmentScheduleService;
use Illuminate\Http\JsonResponse;

class AssessmentScheduleController extends AssessmentsController
{
    public function __construct(
        private AssessmentScheduleService $scheduleService,
    ) {}

    public function store(StoreAssessmentScheduleRequest $request, AssessmentTemplate $template): JsonResponse
    {
        $this->authorize('manageSchedules', $template);

        $schedule = $this->scheduleService->create($template, $request->validated());

        return $this->success(
            AssessmentScheduleResource::make($schedule)->resolve(),
            'Assessment schedule created successfully',
            201,
        );
    }

    public function update(UpdateAssessmentScheduleRequest $request, AssessmentSchedule $schedule): JsonResponse
    {
        $this->authorize('update', $schedule);

        $schedule = $this->scheduleService->update($schedule, $request->validated());

        return $this->success(
            AssessmentScheduleResource::make($schedule)->resolve(),
            'Assessment schedule updated successfully',
        );
    }

    public function destroy(AssessmentSchedule $schedule): JsonResponse
    {
        $this->authorize('delete', $schedule);

        $this->scheduleService->delete($schedule);

        return $this->success(null, 'Assessment schedule deleted successfully');
    }
}
