<?php

namespace App\Domains\Organizations\Http\Controllers;

use App\Domains\Organizations\Data\UpdateSubscriptionData;
use App\Domains\Organizations\Http\Requests\UpdateSubscriptionRequest;
use App\Domains\Organizations\Http\Resources\SubscriptionResource;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends OrganizationsController
{
    public function __construct(
        private SubscriptionService $subscriptionService,
    ) {}

    public function show(Organization $organization): JsonResponse
    {
        $this->authorize('viewSubscription', $organization);

        $subscription = $this->subscriptionService->findForOrganization($organization);

        return $this->success(
            SubscriptionResource::make($subscription)->resolve(),
            'Subscription retrieved successfully',
        );
    }

    public function update(UpdateSubscriptionRequest $request, Organization $organization): JsonResponse
    {
        $this->authorize('updateSubscription', $organization);

        $subscription = $this->subscriptionService->update(
            $organization,
            UpdateSubscriptionData::fromArray($request->validated()),
        );

        return $this->success(
            SubscriptionResource::make($subscription)->resolve(),
            'Subscription updated successfully',
        );
    }
}
