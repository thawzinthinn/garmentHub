<?php

namespace App\Policies;

use App\Models\RfqRecipient;
use App\Models\User;

class RfqRecipientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view material requests');
    }

    public function view(User $user, RfqRecipient $recipient): bool
    {
        return $user->can('view material requests')
            && $recipient->supplierProfile?->user_id === $user->getKey();
    }
}
