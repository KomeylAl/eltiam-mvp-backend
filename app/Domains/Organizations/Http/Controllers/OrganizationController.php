<?php

namespace App\Domains\Organizations\Http\Controllers;

use App\Domains\Organizations\Data\CreateOrganizationData;
use App\Domains\Organizations\Data\UpdateOrganizationData;
use App\Domains\Organizations\Http\Requests\StoreOrganizationRequest;
use App\Domains\Organizations\Http\Requests\UpdateOrganizationRequest;
use App\Domains\Organizations\Http\Resources\OrganizationResource;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationController extends OrganizationsController
{
    public function __construct(
        private OrganizationService $organizationService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Organization::class);

        /** @var \App\Domains\IdentityAccess\Models\User $user */
        $user = $request->user();
        $perPage = min((int) $request->query('per_page', 25), config('eltiam.api.max_per_page', 100));
        $organizations = $this->organizationService->list($user, $perPage);

        return $this->success(
            OrganizationResource::collection($organizations->items())->resolve(),
            'Organizations retrieved successfully',
            200,
            [
                'current_page' => $organizations->currentPage(),
                'last_page' => $organizations->lastPage(),
                'per_page' => $organizations->perPage(),
                'total' => $organizations->total(),
            ],
        );
    }

    public function show(Organization $organization): JsonResponse
    {
        $this->authorize('view', $organization);

        $organization = $this->organizationService->find($organization->id);

        return $this->success(
            OrganizationResource::make($organization)->resolve(),
            'Organization retrieved successfully',
        );
    }

    public function store(StoreOrganizationRequest $request): JsonResponse
    {
        $this->authorize('create', Organization::class);

        /** @var \App\Domains\IdentityAccess\Models\User $user */
        $user = $request->user();

        $organization = $this->organizationService->create(
            CreateOrganizationData::fromArray($request->validated()),
            $user,
        );

        return $this->success(
            OrganizationResource::make($organization)->resolve(),
            'Organization created successfully',
            201,
        );
    }

    public function update(UpdateOrganizationRequest $request, Organization $organization): JsonResponse
    {
        $this->authorize('update', $organization);

        $organization = $this->organizationService->update(
            $organization,
            UpdateOrganizationData::fromArray($request->validated()),
        );

        return $this->success(
            OrganizationResource::make($organization)->resolve(),
            'Organization updated successfully',
        );
    }

    public function destroy(Organization $organization): JsonResponse
    {
        $this->authorize('delete', $organization);

        $this->organizationService->delete($organization);

        return $this->success(null, 'Organization deleted successfully');
    }
}
