<?php

namespace App\Domains\Organizations\Services;

use App\Domains\Organizations\Data\UpdateOrganizationSettingsData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\OrganizationSettings;
use App\Shared\Services\AbstractService;

class OrganizationSettingsService extends AbstractService
{
    public function findForOrganization(Organization $organization): OrganizationSettings
    {
        $settings = $organization->settings;

        if ($settings === null) {
            abort(404, 'Organization settings not found.');
        }

        return $settings;
    }

    public function update(Organization $organization, UpdateOrganizationSettingsData $data): OrganizationSettings
    {
        return $this->transaction(function () use ($organization, $data): OrganizationSettings {
            $settings = $this->findForOrganization($organization);

            $attributes = array_filter([
                'timezone' => $data->timezone,
                'language' => $data->language,
                'notification_preferences' => $data->notificationPreferences,
            ], fn (mixed $value): bool => $value !== null);

            if ($attributes !== []) {
                $settings->update($attributes);
            }

            return $settings->fresh();
        });
    }
}
