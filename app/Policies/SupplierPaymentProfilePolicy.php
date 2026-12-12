<?php

namespace App\Policies;

use App\Models\SupplierPaymentProfile;
use App\Models\User;

class SupplierPaymentProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view material requests');
    }

    public function view(User $user, SupplierPaymentProfile $profile): bool
    {
        return $this->ownsProfile($user, $profile);
    }

    public function create(User $user): bool
    {
        return $user->can('view material requests');
    }

    public function update(User $user, SupplierPaymentProfile $profile): bool
    {
        return $this->ownsProfile($user, $profile);
    }

    private function ownsProfile(User $user, SupplierPaymentProfile $profile): bool
    {
        return $user->can('view material requests')
            && (int) $profile->supplierProfile?->user_id === (int) $user->getKey();
    }
}
