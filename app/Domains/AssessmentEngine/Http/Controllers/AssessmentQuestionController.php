<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Http\Requests\StoreAssessmentQuestionRequest;
use App\Domains\AssessmentEngine\Http\Requests\UpdateAssessmentQuestionRequest;
use App\Domains\AssessmentEngine\Http\Resources\AssessmentQuestionResource;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Services\AssessmentQuestionService;
use Illuminate\Http\JsonResponse;

class AssessmentQuestionController extends AssessmentsController
{
    public function __construct(
        private AssessmentQuestionService $questionService,
    ) {}

    public function store(StoreAssessmentQuestionRequest $request, AssessmentTemplate $template): JsonResponse
    {
        $this->authorize('manageQuestions', $template);

        $question = $this->questionService->create($template, $request->validated());

        return $this->success(
            AssessmentQuestionResource::make($question)->resolve(),
            'Assessment question created successfully',
            201,
        );
    }

    public function update(UpdateAssessmentQuestionRequest $request, AssessmentQuestion $question): JsonResponse
    {
        $this->authorize('update', $question);

        $question = $this->questionService->update($question, $request->validated());

        return $this->success(
            AssessmentQuestionResource::make($question)->resolve(),
            'Assessment question updated successfully',
        );
    }

    public function destroy(AssessmentQuestion $question): JsonResponse
    {
        $this->authorize('delete', $question);

        $this->questionService->delete($question);

        return $this->success(null, 'Assessment question deleted successfully');
    }
}
