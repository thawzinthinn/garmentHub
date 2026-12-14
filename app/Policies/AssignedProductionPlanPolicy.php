<?php

namespace App\Policies;

use App\Models\AssignedProductionPlan;
use App\Models\User;

class AssignedProductionPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view manufacturing');
    }

    public function create(User $user): bool
    {
        return $user->can('view manufacturing');
    }

    public function view(User $user, AssignedProductionPlan $plan): bool
    {
        return $user->can('view manufacturing') && (int) $plan->business_owner_id === (int) $user->getKey();
    }

    public function update(User $user, AssignedProductionPlan $plan): bool
    {
        return $this->view($user, $plan);
    }

    public function delete(User $user, AssignedProductionPlan $plan): bool
    {
        return $this->view($user, $plan);
    }
}
