<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Http\Requests\AssignAssessmentTemplateRequest;
use App\Domains\AssessmentEngine\Http\Resources\PatientAssessmentAssignmentResource;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\AssessmentEngine\Services\PatientAssessmentAssignmentService;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Enums\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientAssessmentAssignmentController extends AssessmentsController
{
    public function __construct(
        private PatientAssessmentAssignmentService $assignmentService,
    ) {}

    public function assign(AssignAssessmentTemplateRequest $request): JsonResponse
    {
        $this->authorize('assign', PatientAssessmentAssignment::class);

        /** @var User $user */
        $user = $request->user();
        $patient = PatientProfile::query()->findOrFail((int) $request->validated('patient_profile_id'));
        $template = AssessmentTemplate::query()->findOrFail((int) $request->validated('template_id'));

        if ($user->hasRole(Role::Therapist->value)) {
            $this->assignmentService->ensureTherapistCanAssign($user, $patient);

            if ((int) $template->therapistProfile?->user_id !== (int) $user->id) {
                abort(403, 'Therapists can only assign their own templates.');
            }
        }

        $assignment = $this->assignmentService->assign($patient, $template, $user);

        return $this->success(
            PatientAssessmentAssignmentResource::make($assignment)->resolve(),
            'Assessment template assigned successfully',
            201,
        );
    }

    public function index(Request $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('viewForPatient', [PatientAssessmentAssignment::class, $patient]);

        $perPage = min(
            (int) $request->query('per_page', config('eltiam.api.default_per_page', 25)),
            config('eltiam.api.max_per_page', 100),
        );

        $assignments = $this->assignmentService->paginateForPatient($patient, $perPage);

        return $this->success(
            PatientAssessmentAssignmentResource::collection($assignments->items())->resolve(),
            'Patient assessments retrieved successfully',
            200,
            [
                'current_page' => $assignments->currentPage(),
                'last_page' => $assignments->lastPage(),
                'per_page' => $assignments->perPage(),
                'total' => $assignments->total(),
            ],
        );
    }

    public function destroy(PatientAssessmentAssignment $assignment): JsonResponse
    {
        $this->authorize('revoke', $assignment);

        $this->assignmentService->revoke($assignment);

        return $this->success(null, 'Assessment assignment revoked successfully');
    }
}
