<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WageLedgerEntry;

class WageLedgerEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->account_type === 'employee' || $user->can('view employee wages');
    }

    public function view(User $user, WageLedgerEntry $entry): bool
    {
        return $user->can('view employee wages')
            && (int) $entry->business_owner_id === (int) $user->getKey();
    }

    public function create(User $user): bool
    {
        return $user->can('view employee wages');
    }

    public function update(User $user, WageLedgerEntry $entry): bool
    {
        return $this->view($user, $entry);
    }

    public function delete(User $user, WageLedgerEntry $entry): bool
    {
        return $this->view($user, $entry);
    }

    public function accept(User $user, WageLedgerEntry $entry): bool
    {
        return $user->account_type === 'employee'
            && (int) $entry->employee_id === (int) $user->getKey();
    }

}
