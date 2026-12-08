<?php

namespace App\Services;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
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

    public function createListing(
        int $supplierProfileId,
        array $data,
        array $photos = []
    ) {
        return DB::transaction(function () use ($supplierProfileId, $data, $photos) {

            $alreadyListed = SupplierMaterialListing::where('supplier_profile_id', $supplierProfileId)
                ->whereHas('material', fn ($query) => $query->where('material_code', $data['material_code']))
                ->exists();

            if ($alreadyListed) {
                throw ValidationException::withMessages([
                    'material_code' => 'You have already listed a material with this code.',
                ]);
            }

            $statusCategory = MasterDataCategory::where('key', 'status')
                ->firstOrFail();

            $pendingStatus = MasterDataItem::where(
                'master_data_category_id',
                $statusCategory->id
            )->where('key', 'pending')->firstOrFail();

            // The catalog is shared across suppliers. Reuse an existing
            // catalog item with this code while creating a separate supplier
            // listing (and color associations) for this supplier.
            $material = MaterialCatalog::firstOrCreate(
                ['material_code' => $data['material_code']],
                [
                    'material_category_id' => $data['material_category_id'],
                    'measurement_unit_id' => $data['measurement_unit_id'],
                    'material_name' => $data['material_name'],
                    'description' => $data['material_description'] ?? null,
                ]
            );

            $listing = SupplierMaterialListing::create([
                'supplier_profile_id' => $supplierProfileId,
                'material_catalog_id' => $material->id,
                'unit_price' => $data['unit_price'] ?? null,
                'minimum_order_quantity' => $data['minimum_order_quantity'] ?? null,
                'availability_status_id' => $data['availability_status_id'],
                'listing_review_status_id' => $pendingStatus->id,
                'description' => $data['listing_description'] ?? null,

            ]);
            // Attach selected colors to this supplier material listing.
            $listing->colors()->sync($data['colors'] ?? []);

            // Save uploaded photos and their information
            foreach ($photos as $photo) {
                $path = $photo->store('materials', 'public');

                $listing->media()->create([
                    'url' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'size' => $photo->getSize(),
                    'uploaded_at' => now(),
                ]);
            }

            return $listing;
        });
    }
    public function updateListing(
        SupplierMaterialListing $listing,
        array $data,
        array $photos = [],
        array $removePhotoIds = []
    ) {
        return DB::transaction(function () use ($listing, $data, $photos, $removePhotoIds) {
            // Update shared material catalog information.
            $material = MaterialCatalog::findOrFail(
                $listing->material_catalog_id
            );

            $material->update([
                'material_name' => $data['material_name'],
                'material_code' => $data['material_code'],
                'material_category_id' => $data['material_category_id'],
                'measurement_unit_id' => $data['measurement_unit_id'],
                'description' => $data['material_description'] ?? null,
            ]);

            // Update supplier listing information.
            $listing->update([
                'unit_price' => $data['unit_price'] ?? null,
                'minimum_order_quantity' => $data['minimum_order_quantity'] ?? null,
                'availability_status_id' => $data['availability_status_id'],
                'description' => $data['listing_description'] ?? null,
            ]);
            // Update selected colors for this listing.
            $listing->colors()->sync($data['colors'] ?? []);

            
            // Remove selected existing photos.
            $removePhotos = $listing->media()
                ->whereIn('id', $removePhotoIds)
                ->get();

            foreach ($removePhotos as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }

            // Upload new photos.
            foreach ($photos as $photo) {
                $path = $photo->store('materials', 'public');

                $listing->media()->create([
                    'url' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'size' => $photo->getSize(),
                    'uploaded_at' => now(),
                ]);
            }

            return $listing;
        });
    }

    public function deleteListing(SupplierMaterialListing $listing)
    {
        return DB::transaction(function () use ($listing) {

            foreach ($listing->media as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }

            return $listing->delete();
        });
    }
}
