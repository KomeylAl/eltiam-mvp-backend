<?php

namespace App\Domains\Therapists\Http\Controllers;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Therapists\Data\CreateTherapistData;
use App\Domains\Therapists\Data\UpdateTherapistData;
use App\Domains\Therapists\Http\Requests\StoreTherapistRequest;
use App\Domains\Therapists\Http\Requests\UpdateTherapistRequest;
use App\Domains\Therapists\Http\Requests\UploadTherapistAvatarRequest;
use App\Domains\Therapists\Http\Resources\TherapistResource;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Domains\Therapists\Services\TherapistAvatarService;
use App\Domains\Therapists\Services\TherapistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TherapistController extends TherapistsController
{
    public function __construct(
        private TherapistService $therapistService,
        private TherapistAvatarService $avatarService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TherapistProfile::class);

        /** @var User $user */
        $user = $request->user();
        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $therapists = $this->therapistService->list($user, $perPage);

        return $this->success(
            TherapistResource::collection($therapists->items())->resolve(),
            'Therapists retrieved successfully',
            200,
            [
                'current_page' => $therapists->currentPage(),
                'last_page' => $therapists->lastPage(),
                'per_page' => $therapists->perPage(),
                'total' => $therapists->total(),
            ],
        );
    }

    public function show(TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('view', $therapist);

        $therapist = $this->therapistService->find($therapist->id);

        return $this->success(
            TherapistResource::make($therapist)->resolve(),
            'Therapist retrieved successfully',
        );
    }

    public function store(StoreTherapistRequest $request): JsonResponse
    {
        $this->authorize('create', TherapistProfile::class);

        $therapist = $this->therapistService->create(
            CreateTherapistData::fromArray($request->validated()),
        );

        return $this->success(
            TherapistResource::make($therapist)->resolve(),
            'Therapist created successfully',
            201,
        );
    }

    public function update(UpdateTherapistRequest $request, TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('update', $therapist);

        $therapist = $this->therapistService->update(
            $therapist,
            UpdateTherapistData::fromArray($request->validated()),
        );

        return $this->success(
            TherapistResource::make($therapist)->resolve(),
            'Therapist updated successfully',
        );
    }

    public function destroy(TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('delete', $therapist);

        $this->therapistService->delete($therapist);

        return $this->success(null, 'Therapist deleted successfully');
    }

    public function uploadAvatar(UploadTherapistAvatarRequest $request, TherapistProfile $therapist): JsonResponse
    {
        $this->authorize('uploadAvatar', $therapist);

        $therapist = $this->avatarService->store($therapist, $request->file('avatar'));

        return $this->success(
            TherapistResource::make($therapist)->resolve(),
            'Therapist avatar uploaded successfully',
        );
    }
}
