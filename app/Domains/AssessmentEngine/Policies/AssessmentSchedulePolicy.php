<?php

namespace App\Domains\AssessmentEngine\Policies;

use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\IdentityAccess\Models\User;

class AssessmentSchedulePolicy
{
    public function update(User $user, AssessmentSchedule $schedule): bool
    {
        return app(AssessmentTemplatePolicy::class)->update($user, $schedule->template);
    }

    public function delete(User $user, AssessmentSchedule $schedule): bool
    {
        return app(AssessmentTemplatePolicy::class)->delete($user, $schedule->template);
    }
}
