<?php

namespace App\Policies;

use App\Models\BusinessAccessRequest;
use App\Models\User;

class BusinessAccessRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view access requests');
    }

    public function view(User $user, BusinessAccessRequest $request): bool
    {
        return $user->can('view access requests')
            && ((int) $request->business_owner_id === (int) $user->getKey()
                || $request->business()->where('owner_user_id', $user->getKey())->exists());
    }
}
