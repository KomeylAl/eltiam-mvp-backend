<?php

namespace App\Domains\Organizations\Services;

use App\Domains\Organizations\Data\SubscriptionStatus;
use App\Domains\Organizations\Data\UpdateSubscriptionData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\Subscription;
use App\Shared\Services\AbstractService;
use Illuminate\Validation\ValidationException;

class SubscriptionService extends AbstractService
{
    public function findForOrganization(Organization $organization): Subscription
    {
        $subscription = $organization->activeSubscription;

        if ($subscription === null) {
            $subscription = $organization->subscriptions()->latest('id')->first();
        }

        if ($subscription === null) {
            abort(404, 'Subscription not found.');
        }

        return $subscription;
    }

    public function createTrialSubscription(Organization $organization): Subscription
    {
        $trialDays = (int) config('eltiam.organization.trial_days', 30);
        $planName = (string) config('eltiam.organization.trial_plan_name', 'Trial');

        return Subscription::query()->create([
            'organization_id' => $organization->id,
            'plan_name' => $planName,
            'status' => SubscriptionStatus::Trial,
            'starts_at' => now(),
            'expires_at' => now()->addDays($trialDays),
        ]);
    }

    public function update(Organization $organization, UpdateSubscriptionData $data): Subscription
    {
        return $this->transaction(function () use ($organization, $data): Subscription {
            $subscription = $this->findForOrganization($organization);

            $attributes = array_filter([
                'plan_name' => $data->planName,
                'status' => $data->status,
                'starts_at' => $data->startsAt,
                'expires_at' => $data->expiresAt,
            ], fn (mixed $value): bool => $value !== null);

            if ($data->status !== null && in_array($data->status, [SubscriptionStatus::Trial, SubscriptionStatus::Active], true)) {
                $this->ensureSingleActiveSubscription($organization, $subscription->id);
            }

            if ($attributes !== []) {
                $subscription->update($attributes);
            }

            return $subscription->fresh();
        });
    }

    private function ensureSingleActiveSubscription(Organization $organization, int $currentSubscriptionId): void
    {
        $existingActive = $organization->subscriptions()
            ->where('id', '!=', $currentSubscriptionId)
            ->whereIn('status', SubscriptionStatus::activeStatuses())
            ->exists();

        if ($existingActive) {
            throw ValidationException::withMessages([
                'status' => ['Organization already has an active subscription.'],
            ]);
        }
    }
}
