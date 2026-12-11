<?php

namespace App\Policies;

use App\Models\SupplierMaterialListing;
use App\Models\User;

class SupplierMaterialListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage material listings')
            || $user->can('view supplier marketplace')
            || $user->can('manage system permissions');
    }

    public function view(User $user, SupplierMaterialListing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    public function update(User $user, SupplierMaterialListing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    public function delete(User $user, SupplierMaterialListing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    private function ownsListing(User $user, SupplierMaterialListing $listing): bool
    {
        return $user->can('manage material listings')
            && (int) $listing->supplierProfile?->user_id === (int) $user->id;
    }
}
