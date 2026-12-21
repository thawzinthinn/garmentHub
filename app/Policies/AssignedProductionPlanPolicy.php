<?php

namespace App\Policies;

use App\Models\AssignedProductionPlan;
use App\Models\User;

class AssignedProductionPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view manufacturing') || $user->can('view production tasks');
    }

    public function create(User $user): bool
    {
        return $user->can('view manufacturing');
    }

    public function view(User $user, AssignedProductionPlan $plan): bool
    {
        $isOwner = (int) $plan->business_owner_id === (int) $user->getKey();
        $isAssignedEmployee = (int) $plan->employee_id === (int) $user->getKey();

        return ($isOwner && $user->can('view manufacturing'))
            || ($isAssignedEmployee && $user->can('view production tasks'));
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
