<?php

namespace App\Repositories;

use App\Contracts\SupplierMaterialListingInterface;
use Illuminate\Database\Eloquent\Builder;

class SupplierMaterialListingRepository extends BaseRepository implements SupplierMaterialListingInterface
{
    public function __construct()
    {
        parent::__construct('SupplierMaterialListing');
    }

    public function getSupplierListings(int $supplierProfileId): Builder
    {
        return $this->query()
            ->with([
                'material.category',
                'material.measurementUnit',
                'colors',
                'media',
            ])
            ->where('supplier_profile_id', $supplierProfileId)
            ->latest();
    }
}
