<?php

namespace App\Repositories;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use Illuminate\Database\Eloquent\Builder;

class SupplierMaterialListingRepository extends BaseRepository implements SupplierMaterialListingInterface
{
    public function __construct()
    {
        parent::__construct('SupplierMaterialListing');
    }

    /**
     * Retrieve listings belonging to a supplier.
     */
    public function getSupplierListings(int $supplierProfileId): Builder
    {
        return $this->query()
            ->with([
                'supplierProfile.user.media',
                'material.category',
                'material.measurementUnit',
                'colors',
                'media',
            ])
            ->where('supplier_profile_id', $supplierProfileId)
            ->latest();
    }

    /**
     * Check whether this supplier already listed a material code.
     */
    public function hasListedMaterialCode(
        int $supplierProfileId,
        string $materialCode
    ): bool {
        return $this->query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->whereHas('material', function ($query) use ($materialCode) {
                $query->where('material_code', $materialCode);
            })
            ->exists();
    }

    /**
     * Find an existing shared catalog material or create one.
     */
    public function findOrCreateMaterial(array $data): MaterialCatalog
    {
        return MaterialCatalog::firstOrCreate(
            ['material_code' => $data['material_code']],
            [
                'material_category_id' => $data['material_category_id'],
                'measurement_unit_id' => $data['measurement_unit_id'],
                'material_name' => $data['material_name'],
                'description' => $data['material_description'] ?? null,
            ]
        );
    }

    /**
     * Retrieve the pending listing review status ID.
     */
    public function getPendingReviewStatusId(): int
    {
        $categoryId = MasterDataCategory::query()
            ->where('key', 'status')
            ->value('id');

        if (!$categoryId) {
            throw new \RuntimeException(
                'Master data category "status" is not configured.'
            );
        }

        $pendingStatusId = MasterDataItem::query()
            ->where('master_data_category_id', $categoryId)
            ->where('key', 'pending')
            ->where('is_active', true)
            ->value('id');

        if (!$pendingStatusId) {
            throw new \RuntimeException(
                'Pending listing review status is not configured.'
            );
        }

        return (int) $pendingStatusId;
    }

    /**
     * Find a listing belonging to a specific supplier.
     */
    public function findSupplierListing(
        int $supplierProfileId,
        int $listingId
    ): ?SupplierMaterialListing {
        return $this->query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->find($listingId);
    }
}
