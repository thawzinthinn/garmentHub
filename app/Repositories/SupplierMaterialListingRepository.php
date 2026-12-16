<?php

namespace App\Repositories;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
                'reviewStatus',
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

    public function supplierListingNotifications(int $userId): Collection
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('related_type', 'supplier_material_listing')
            ->latest('created_at')
            ->limit(30)
            ->get(['id', 'title', 'message', 'read_at', 'created_at', 'related_id']);
    }

    public function syncListingDecisionNotifications(int $userId): void
    {
        $decisions = DB::table('supplier_material_listings as listings')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'listings.listing_review_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('suppliers.user_id', $userId)
            ->where('categories.key', 'status')
            ->whereIn('statuses.key', ['approved', 'rejected'])
            ->whereNotNull('listings.reviewed_at')
            ->whereNotExists(function ($query) use ($userId) {
                $query->selectRaw('1')
                    ->from('notifications')
                    ->where('notifications.user_id', $userId)
                    ->where('notifications.related_type', 'supplier_material_listing')
                    ->whereColumn('notifications.related_id', 'listings.id');
            })
            ->get([
                'listings.id', 'listings.rejection_reason', 'listings.reviewed_at',
                'materials.material_name', 'statuses.id as notification_type_id', 'statuses.key as decision',
            ]);

        foreach ($decisions as $decision) {
            $approved = $decision->decision === 'approved';
            $message = $approved
                ? "Your material listing \"{$decision->material_name}\" was approved and is available in the marketplace."
                : "Your material listing \"{$decision->material_name}\" was rejected. Reason: " . ($decision->rejection_reason ?: 'No reason was provided.');

            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $decision->notification_type_id,
                'title' => $approved ? 'Material listing approved' : 'Material listing rejected',
                'message' => $message,
                'related_type' => 'supplier_material_listing',
                'related_id' => $decision->id,
                'created_at' => $decision->reviewed_at,
            ]);
        }
    }

    public function markSupplierListingNotificationsRead(int $userId): int
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('related_type', 'supplier_material_listing')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
