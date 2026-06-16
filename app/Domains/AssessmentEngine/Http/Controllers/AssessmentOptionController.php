<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Http\Requests\StoreAssessmentOptionRequest;
use App\Domains\AssessmentEngine\Http\Requests\UpdateAssessmentOptionRequest;
use App\Domains\AssessmentEngine\Http\Resources\AssessmentOptionResource;
use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Services\AssessmentOptionService;
use Illuminate\Http\JsonResponse;

class AssessmentOptionController extends AssessmentsController
{
    public function __construct(
        private AssessmentOptionService $optionService,
    ) {}

    public function store(StoreAssessmentOptionRequest $request, AssessmentQuestion $question): JsonResponse
    {
        $this->authorize('manageQuestions', $question->template);

        $option = $this->optionService->create($question, $request->validated());

        return $this->success(
            AssessmentOptionResource::make($option)->resolve(),
            'Assessment option created successfully',
            201,
        );
    }

    public function update(UpdateAssessmentOptionRequest $request, AssessmentOption $option): JsonResponse
    {
        $this->authorize('update', $option);

        $option = $this->optionService->update($option, $request->validated());

        return $this->success(
            AssessmentOptionResource::make($option)->resolve(),
            'Assessment option updated successfully',
        );
    }

    public function destroy(AssessmentOption $option): JsonResponse
    {
        $this->authorize('delete', $option);

        $this->optionService->delete($option);

        return $this->success(null, 'Assessment option deleted successfully');
    }
}
