<?php

namespace App\Domains\Patients\Http\Controllers;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Data\CreatePatientData;
use App\Domains\Patients\Data\UpdatePatientData;
use App\Domains\Patients\Http\Requests\StorePatientRequest;
use App\Domains\Patients\Http\Requests\UpdatePatientRequest;
use App\Domains\Patients\Http\Resources\PatientResource;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Patients\Services\PatientService;
use App\Domains\Patients\Services\PatientTimelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientController extends PatientsController
{
    public function __construct(
        private PatientService $patientService,
        private PatientTimelineService $timelineService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PatientProfile::class);

        /** @var User $user */
        $user = $request->user();
        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $patients = $this->patientService->list($user, $perPage);

        return $this->success(
            PatientResource::collection($patients->items())->resolve(),
            'Patients retrieved successfully',
            200,
            [
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
            ],
        );
    }

    public function show(PatientProfile $patient): JsonResponse
    {
        $this->authorize('view', $patient);

        $patient = $this->patientService->find($patient->id);

        return $this->success(
            PatientResource::make($patient)->resolve(),
            'Patient retrieved successfully',
        );
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $this->authorize('create', PatientProfile::class);

        $patient = $this->patientService->create(
            CreatePatientData::fromArray($request->validated()),
        );

        return $this->success(
            PatientResource::make($patient)->resolve(),
            'Patient created successfully',
            201,
        );
    }

    public function update(UpdatePatientRequest $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('update', $patient);

        $patient = $this->patientService->update(
            $patient,
            UpdatePatientData::fromArray($request->validated()),
        );

        return $this->success(
            PatientResource::make($patient)->resolve(),
            'Patient updated successfully',
        );
    }

    public function destroy(PatientProfile $patient): JsonResponse
    {
        $this->authorize('delete', $patient);

        $this->patientService->delete($patient);

        return $this->success(null, 'Patient deleted successfully');
    }

    public function timeline(Request $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('viewTimeline', $patient);

        $perPage = min(
            (int) $request->query('per_page', config('eltiam.api.default_per_page', 25)),
            config('eltiam.api.max_per_page', 100),
        );
        $page = max((int) $request->query('page', 1), 1);

        $timeline = $this->timelineService->paginate($patient, $perPage, $page);

        return $this->success(
            $timeline->items(),
            'Patient timeline retrieved successfully',
            200,
            [
                'current_page' => $timeline->currentPage(),
                'last_page' => $timeline->lastPage(),
                'per_page' => $timeline->perPage(),
                'total' => $timeline->total(),
            ],
        );
    }
}
