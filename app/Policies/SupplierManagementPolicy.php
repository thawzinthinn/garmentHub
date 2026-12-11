<?php

namespace App\Policies;

use App\Models\SupplierProfile;
use App\Models\User;

class SupplierManagementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage system permissions');
    }
}
