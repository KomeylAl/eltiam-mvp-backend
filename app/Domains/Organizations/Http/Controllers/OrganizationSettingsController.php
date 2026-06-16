<?php

namespace App\Domains\Organizations\Http\Controllers;

use App\Domains\Organizations\Data\UpdateOrganizationSettingsData;
use App\Domains\Organizations\Http\Requests\UpdateOrganizationSettingsRequest;
use App\Domains\Organizations\Http\Resources\OrganizationSettingsResource;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationSettingsService;
use Illuminate\Http\JsonResponse;

class OrganizationSettingsController extends OrganizationsController
{
    public function __construct(
        private OrganizationSettingsService $settingsService,
    ) {}

    public function show(Organization $organization): JsonResponse
    {
        $this->authorize('viewSettings', $organization);

        $settings = $this->settingsService->findForOrganization($organization);

        return $this->success(
            OrganizationSettingsResource::make($settings)->resolve(),
            'Organization settings retrieved successfully',
        );
    }

    public function update(UpdateOrganizationSettingsRequest $request, Organization $organization): JsonResponse
    {
        $this->authorize('updateSettings', $organization);

        $settings = $this->settingsService->update(
            $organization,
            UpdateOrganizationSettingsData::fromArray($request->validated()),
        );

        return $this->success(
            OrganizationSettingsResource::make($settings)->resolve(),
            'Organization settings updated successfully',
        );
    }
}
