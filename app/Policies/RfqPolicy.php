<?php

namespace App\Policies;

use App\Models\Rfq;
use App\Models\User;

class RfqPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view rfqs');
    }

    public function view(User $user, Rfq $rfq): bool
    {
        return $user->can('view rfqs') && $this->ownsRfq($user, $rfq);
    }

    public function create(User $user): bool
    {
        return $user->can('view rfqs');
    }

    public function update(User $user, Rfq $rfq): bool
    {
        return $user->can('manage rfqs') && $this->ownsRfq($user, $rfq);
    }

    public function delete(User $user, Rfq $rfq): bool
    {
        // The business owner RFQ workflow is granted through `view rfqs`; no
        // separate `manage rfqs` permission is defined for this feature.
        return $user->can('view rfqs') && $this->ownsRfq($user, $rfq);
    }

    private function ownsRfq(User $user, Rfq $rfq): bool
    {
        return (int) $rfq->created_by === (int) $user->getKey()
            || $rfq->business()
                ->where('owner_user_id', $user->getKey())
                ->exists();
    }
}
