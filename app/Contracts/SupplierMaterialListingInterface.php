<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface SupplierMaterialListingInterface extends BaseInterface
{
    public function getSupplierListings(int $supplierProfileId): Builder;
}