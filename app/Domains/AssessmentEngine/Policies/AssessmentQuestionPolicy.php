<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\IdentityAccess\Models\User;

class AssessmentQuestionPolicy
{
    public function update(User $user, AssessmentQuestion $question): bool
    {
        return app(AssessmentTemplatePolicy::class)->update($user, $question->template);
    }

    public function delete(User $user, AssessmentQuestion $question): bool
    {
        return app(AssessmentTemplatePolicy::class)->delete($user, $question->template);
    }
}
