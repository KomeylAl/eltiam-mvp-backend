<?php

use App\Shared\Actions\AbstractAction;
use App\Shared\Data\AbstractData;
use App\Shared\Services\AbstractService;

it('defines abstract foundation classes', function (): void {
    expect(class_exists(AbstractAction::class))->toBeTrue()
        ->and(class_exists(AbstractService::class))->toBeTrue()
        ->and(class_exists(AbstractData::class))->toBeTrue()
        ->and(class_exists(\App\Shared\Models\OrganizationScopedModel::class))->toBeTrue();
});
