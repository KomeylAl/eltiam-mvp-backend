<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Data\CreateAssessmentTemplateData;
use App\Domains\AssessmentEngine\Data\UpdateAssessmentTemplateData;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AssessmentTemplateService extends AbstractService
{
    public function list(User $actor, int $perPage = 25): LengthAwarePaginator
    {
        $query = AssessmentTemplate::query()
            ->with(['therapistProfile.user'])
            ->latest();

        if ($actor->hasRole(Role::SuperAdmin->value)) {
            return $query->paginate($perPage);
        }

        if ($actor->hasRole(Role::OrganizationAdmin->value)) {
            return $query->paginate($perPage);
        }

        if ($actor->hasRole(Role::Therapist->value)) {
            return $query
                ->whereHas('therapistProfile', fn ($therapistQuery) => $therapistQuery->where('user_id', $actor->id))
                ->paginate($perPage);
        }

        return $query->whereRaw('1 = 0')->paginate($perPage);
    }

    public function find(int $id): AssessmentTemplate
    {
        return AssessmentTemplate::query()
            ->with(['therapistProfile.user', 'questions.options', 'schedules'])
            ->findOrFail($id);
    }

    public function create(CreateAssessmentTemplateData $data): AssessmentTemplate
    {
        return AssessmentTemplate::query()->create([
            'organization_id' => $data->organizationId,
            'therapist_profile_id' => $data->therapistProfileId,
            'root_template_id' => null,
            'version' => 1,
            'name' => $data->name,
            'description' => $data->description,
            'is_active' => $data->isActive,
        ])->load(['therapistProfile.user']);
    }

    public function update(AssessmentTemplate $template, UpdateAssessmentTemplateData $data): AssessmentTemplate
    {
        $attributes = array_filter([
            'name' => $data->name,
            'description' => $data->description,
            'is_active' => $data->isActive,
        ], fn (mixed $value): bool => $value !== null);

        if ($attributes !== []) {
            $template->update($attributes);
        }

        return $template->fresh(['therapistProfile.user', 'questions.options', 'schedules']);
    }

    public function delete(AssessmentTemplate $template): void
    {
        $template->delete();
    }
}
