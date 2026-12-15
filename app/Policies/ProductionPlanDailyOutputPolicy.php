<?php

namespace App\Policies;

use App\Models\User;

class ProductionPlanDailyOutputPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view finished goods');
    }
}
