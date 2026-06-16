<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\IdentityAccess\Models\User;
use App\Shared\Enums\Role;
use App\Shared\Policies\Concerns\ManagesOrganizationAccess;

class AssessmentTemplatePolicy
{
    use ManagesOrganizationAccess;

    public function viewAny(User $user): bool
    {
        return $user->can('assessment_templates.view');
    }

    public function view(User $user, AssessmentTemplate $template): bool
    {
        if (! $user->can('assessment_templates.view')) {
            return false;
        }

        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($template->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && (int) $template->therapistProfile?->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('assessment_templates.create');
    }

    public function update(User $user, AssessmentTemplate $template): bool
    {
        if (! $user->can('assessment_templates.update')) {
            return false;
        }

        return $this->ownsTemplate($user, $template);
    }

    public function delete(User $user, AssessmentTemplate $template): bool
    {
        if (! $user->can('assessment_templates.delete')) {
            return false;
        }

        return $this->ownsTemplate($user, $template);
    }

    public function manageQuestions(User $user, AssessmentTemplate $template): bool
    {
        return $this->update($user, $template);
    }

    public function manageSchedules(User $user, AssessmentTemplate $template): bool
    {
        return $this->update($user, $template);
    }

    private function ownsTemplate(User $user, AssessmentTemplate $template): bool
    {
        if ($user->hasRole(Role::SuperAdmin->value)) {
            return true;
        }

        if ($user->isOrganizationAdminOf($template->organization_id)) {
            return true;
        }

        return $user->hasRole(Role::Therapist->value)
            && (int) $template->therapistProfile?->user_id === (int) $user->id;
    }
}
