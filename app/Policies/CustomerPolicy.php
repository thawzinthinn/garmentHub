<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view customers');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->can('view customers') && $this->ownsCustomer($user, $customer);
    }

    public function create(User $user): bool
    {
        return $user->can('view customers');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->can('view customers') && $this->ownsCustomer($user, $customer);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->can('view customers') && $this->ownsCustomer($user, $customer);
    }

    private function ownsCustomer(User $user, Customer $customer): bool
    {
        return $customer->business()
            ->where('owner_user_id', $user->getKey())
            ->exists();
    }
}
