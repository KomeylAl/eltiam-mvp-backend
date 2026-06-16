<?php

namespace App\Domains\Patients\Http\Controllers;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Patients\Http\Requests\StoreClinicalNoteRequest;
use App\Domains\Patients\Http\Requests\UpdateClinicalNoteRequest;
use App\Domains\Patients\Http\Resources\ClinicalNoteResource;
use App\Domains\Patients\Models\ClinicalNote;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Patients\Services\ClinicalNoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClinicalNoteController extends PatientsController
{
    public function __construct(
        private ClinicalNoteService $noteService,
    ) {}

    public function index(Request $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('viewNotes', $patient);

        $perPage = min(
            (int) $request->query('per_page', config('eltiam.api.default_per_page', 25)),
            config('eltiam.api.max_per_page', 100),
        );

        $notes = $this->noteService->paginateForPatient($patient, $perPage);

        return $this->success(
            ClinicalNoteResource::collection($notes->items())->resolve(),
            'Clinical notes retrieved successfully',
            200,
            [
                'current_page' => $notes->currentPage(),
                'last_page' => $notes->lastPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
            ],
        );
    }

    public function store(StoreClinicalNoteRequest $request, PatientProfile $patient): JsonResponse
    {
        $this->authorize('createNotes', $patient);

        /** @var User $user */
        $user = $request->user();

        $note = $this->noteService->create($patient, $user, $request->validated('note'));

        return $this->success(
            ClinicalNoteResource::make($note)->resolve(),
            'Clinical note created successfully',
            201,
        );
    }

    public function update(UpdateClinicalNoteRequest $request, ClinicalNote $note): JsonResponse
    {
        $this->authorize('update', $note);

        $note = $this->noteService->update($note, $request->validated('note'));

        return $this->success(
            ClinicalNoteResource::make($note)->resolve(),
            'Clinical note updated successfully',
        );
    }

    public function destroy(ClinicalNote $note): JsonResponse
    {
        $this->authorize('delete', $note);

        $this->noteService->delete($note);

        return $this->success(null, 'Clinical note deleted successfully');
    }
}
