<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Data\SubmitAssessmentSessionData;
use App\Domains\AssessmentEngine\Http\Requests\SubmitAssessmentSessionRequest;
use App\Domains\AssessmentEngine\Http\Resources\AssessmentSessionResource;
use App\Domains\AssessmentEngine\Http\Resources\MobileAssessmentResource;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Services\AssessmentSubmissionService;
use App\Domains\AssessmentEngine\Services\MobileAssessmentService;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Services\PatientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MobileAssessmentController extends AssessmentsController
{
    public function __construct(
        private MobileAssessmentService $mobileAssessmentService,
        private AssessmentSubmissionService $submissionService,
        private PatientService $patientService,
    ) {}

    public function current(Request $request): JsonResponse
    {
        $this->authorize('submit', AssessmentSession::class);

        /** @var User $user */
        $user = $request->user();
        $patient = $this->patientService->resolveOwnProfile($user);
        $hour = $request->query('hour') !== null ? (int) $request->query('hour') : null;

        $assessments = $this->mobileAssessmentService->currentAssessments($patient, $hour);

        return $this->success(
            MobileAssessmentResource::collection($assessments)->resolve(),
            'Current assessments retrieved successfully',
        );
    }

    public function submit(SubmitAssessmentSessionRequest $request): JsonResponse
    {
        $this->authorize('submit', AssessmentSession::class);

        /** @var User $user */
        $user = $request->user();
        $patient = $this->patientService->resolveOwnProfile($user);

        $session = $this->submissionService->submit(
            $patient,
            SubmitAssessmentSessionData::fromArray($request->validated()),
        );

        return $this->success(
            AssessmentSessionResource::make($session)->resolve(),
            'Assessment submitted successfully',
            201,
        );
    }
}
