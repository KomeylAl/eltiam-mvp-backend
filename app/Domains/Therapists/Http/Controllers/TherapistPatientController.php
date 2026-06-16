<?php

namespace App\Domains\Therapists\Http\Controllers;

use App\Domains\Patients\Http\Resources\PatientResource;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Domains\Therapists\Services\TherapistService;
use Illuminate\Http\JsonResponse;

class TherapistPatientController extends TherapistsController
{
    public function __construct(
        private TherapistService $therapistService,
    ) {}

    public function index(TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('viewPatients', $therapist);

        $patients = $this->therapistService->listPatients($therapist);

        return $this->success(
            PatientResource::collection($patients)->resolve(),
            'Therapist patients retrieved successfully',
        );
    }
}
