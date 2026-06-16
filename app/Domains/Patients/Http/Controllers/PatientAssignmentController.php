<?php

namespace App\Domains\Patients\Http\Controllers;

use App\Domains\Patients\Http\Requests\AssignTherapistRequest;
use App\Domains\Patients\Http\Resources\TherapistSummaryResource;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Domains\Therapists\Services\TherapistAssignmentService;
use Illuminate\Http\JsonResponse;

class PatientAssignmentController extends PatientsController
{
    public function __construct(
        private TherapistAssignmentService $assignmentService,
    ) {}

    public function assign(AssignTherapistRequest $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('assignTherapist', $patient);

        $therapist = TherapistProfile::query()->findOrFail($request->validated('therapist_id'));

        $assignment = $this->assignmentService->assign(
            $patient,
            $therapist,
            $request->user(),
        );

        return $this->success([
            'assignment_id' => $assignment->id,
            'therapist' => TherapistSummaryResource::make($assignment->therapistProfile)->resolve(),
        ], 'Therapist assigned successfully', 201);
    }

    public function unassign(PatientProfile $patient, TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('assignTherapist', $patient);

        $this->assignmentService->revoke($patient, $therapist);

        return $this->success(null, 'Therapist assignment removed successfully');
    }

    public function therapists(PatientProfile $patient): JsonResponse
    {
        $this->authorize('view', $patient);

        $therapists = $this->assignmentService->listTherapistsForPatient($patient);

        return $this->success(
            TherapistSummaryResource::collection($therapists)->resolve(),
            'Patient therapists retrieved successfully',
        );
    }
}
