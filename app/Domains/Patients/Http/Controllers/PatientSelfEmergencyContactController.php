<?php

namespace App\Domains\Patients\Http\Controllers;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Http\Requests\StoreEmergencyContactRequest;
use App\Domains\Patients\Http\Requests\UpdateEmergencyContactRequest;
use App\Domains\Patients\Http\Resources\EmergencyContactResource;
use App\Domains\Patients\Models\EmergencyContact;
use App\Domains\Patients\Services\EmergencyContactService;
use App\Domains\Patients\Services\PatientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientSelfEmergencyContactController extends PatientsController
{
    public function __construct(
        private EmergencyContactService $contactService,
        private PatientService $patientService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('manageOwn', EmergencyContact::class);

        /** @var User $user */
        $user = $request->user();
        $patient = $this->patientService->resolveOwnProfile($user);
        $perPage = min(
            (int) $request->query('per_page', config('eltiam.api.default_per_page', 25)),
            config('eltiam.api.max_per_page', 100),
        );

        $contacts = $this->contactService->paginateForPatient($patient, $perPage);

        return $this->success(
            EmergencyContactResource::collection($contacts->items())->resolve(),
            'Emergency contacts retrieved successfully',
            200,
            [
                'current_page' => $contacts->currentPage(),
                'last_page' => $contacts->lastPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
            ],
        );
    }

    public function store(StoreEmergencyContactRequest $request): JsonResponse
    {
        $this->authorize('createOwn', EmergencyContact::class);

        /** @var User $user */
        $user = $request->user();
        $patient = $this->patientService->resolveOwnProfile($user);

        $contact = $this->contactService->create($patient, $request->validated());

        return $this->success(
            EmergencyContactResource::make($contact)->resolve(),
            'Emergency contact created successfully',
            201,
        );
    }

    public function update(UpdateEmergencyContactRequest $request, EmergencyContact $contact): JsonResponse
    {
        $this->authorize('updateOwn', $contact);

        $contact = $this->contactService->update($contact, $request->validated());

        return $this->success(
            EmergencyContactResource::make($contact)->resolve(),
            'Emergency contact updated successfully',
        );
    }

    public function destroy(EmergencyContact $contact): JsonResponse
    {
        $this->authorize('deleteOwn', $contact);

        $this->contactService->delete($contact);

        return $this->success(null, 'Emergency contact deleted successfully');
    }
}
