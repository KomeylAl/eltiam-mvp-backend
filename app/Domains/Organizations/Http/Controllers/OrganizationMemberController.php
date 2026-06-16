<?php

namespace App\Domains\Organizations\Http\Controllers;

use App\Domains\Organizations\Data\AddOrganizationMemberData;
use App\Domains\Organizations\Http\Requests\StoreOrganizationMemberRequest;
use App\Domains\Organizations\Http\Resources\OrganizationMemberResource;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationMemberService;
use Illuminate\Http\JsonResponse;

class OrganizationMemberController extends OrganizationsController
{
    public function __construct(
        private OrganizationMemberService $memberService,
    ) {}

    public function index(Organization $organization): JsonResponse
    {
        $this->authorize('viewMembers', $organization);

        $members = $this->memberService->list($organization);

        return $this->success(
            OrganizationMemberResource::collection($members)->resolve(),
            'Organization members retrieved successfully',
        );
    }

    public function store(StoreOrganizationMemberRequest $request, Organization $organization): JsonResponse
    {
        $this->authorize('addMember', $organization);

        $member = $this->memberService->add(
            $organization,
            AddOrganizationMemberData::fromArray($request->validated()),
        );

        return $this->success(
            OrganizationMemberResource::make($member)->resolve(),
            'Organization member added successfully',
            201,
        );
    }

    public function destroy(Organization $organization, int $user): JsonResponse
    {
        $this->authorize('removeMember', $organization);

        $this->memberService->remove($organization, $user);

        return $this->success(null, 'Organization member removed successfully');
    }
}
