<?php

namespace App\Services;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierMaterialListings extends Common
{
    protected SupplierMaterialListingInterface $supplierMaterialListing;

    public function __construct(
        SupplierMaterialListingInterface $supplierMaterialListing
    ) {
        parent::__construct($supplierMaterialListing);

        $this->supplierMaterialListing = $supplierMaterialListing;
    }

    public function getSupplierListings(int $supplierProfileId)
    {
        return $this->supplierMaterialListing
            ->getSupplierListings($supplierProfileId)
            ->paginate(10);
    }

    public function createListing(int $supplierProfileId, array $data)
    {
        return DB::transaction(function () use ($supplierProfileId, $data) {

            // Check whether material code already exists
            if (MaterialCatalog::where('material_code', $data['material_code'])->exists()) {
                throw ValidationException::withMessages([
                    'material_code' => 'This material code already exists.',
                ]);
            }

            // Get Pending review status
            $statusCategory = MasterDataCategory::where('key', 'status')
                ->firstOrFail();

            $pendingStatus = MasterDataItem::where(
                'master_data_category_id',
                $statusCategory->id
            )->where('key', 'pending')->firstOrFail();

            // Create material in shared catalog
            $material = MaterialCatalog::create([
                'material_category_id' => $data['material_category_id'],
                'measurement_unit_id' => $data['measurement_unit_id'],
                'material_name' => $data['material_name'],
                'material_code' => $data['material_code'],
                'description' => $data['material_description'] ?? null,
            ]);

            // Create supplier listing
            return SupplierMaterialListing::create([
                'supplier_profile_id' => $supplierProfileId,
                'material_catalog_id' => $material->id,
                'unit_price' => $data['unit_price'] ?? null,
                'minimum_order_quantity' => $data['minimum_order_quantity'] ?? null,
                'availability_status_id' => $data['availability_status_id'],
                'listing_review_status_id' => $pendingStatus->id,
                'description' => $data['listing_description'] ?? null,
            ]);
        });
    }
}