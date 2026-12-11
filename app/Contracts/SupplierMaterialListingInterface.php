<?php

namespace App\Contracts;

use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use Illuminate\Database\Eloquent\Builder;

interface SupplierMaterialListingInterface extends BaseInterface
{
    public function getSupplierListings(int $supplierProfileId): Builder;

    public function hasListedMaterialCode(
        int $supplierProfileId,
        string $materialCode
    ): bool;

    public function findOrCreateMaterial(array $data): MaterialCatalog;

    public function getPendingReviewStatusId(): int;

    public function findSupplierListing(
        int $supplierProfileId,
        int $listingId
    ): ?SupplierMaterialListing;
}
