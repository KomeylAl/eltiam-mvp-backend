<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\IdentityAccess\Models\User;

class AssessmentOptionPolicy
{
    public function update(User $user, AssessmentOption $option): bool
    {
        return app(AssessmentTemplatePolicy::class)->update($user, $option->question->template);
    }

    public function delete(User $user, AssessmentOption $option): bool
    {
        return app(AssessmentTemplatePolicy::class)->delete($user, $option->question->template);
    }
}
