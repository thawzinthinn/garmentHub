<?php

namespace App\Repositories;

use App\Contracts\MarketplaceMonitoringInterface;
use App\Models\SupplierMaterialListing;
use Illuminate\Support\Facades\DB;

class MarketplaceMonitoringRepository extends BaseRepository implements MarketplaceMonitoringInterface
{
    public function __construct()
    {
        parent::__construct('SupplierMaterialListing');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()->latest()->paginate(15);
    }

    public function marketplaceMonitoringData(): array
    {
        $listings = DB::table('supplier_material_listings as listings')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
            ->leftJoin('master_data_items as review_statuses', 'review_statuses.id', '=', 'listings.listing_review_status_id')
            ->leftJoin('master_data_items as availability_statuses', 'availability_statuses.id', '=', 'listings.availability_status_id')
            ->select([
                'listings.id', 'listings.rejection_reason',
                'materials.material_name', 'suppliers.supplier_name', 'listings.unit_price',
                'review_statuses.value as review_status', 'availability_statuses.value as availability_status',
                'listings.created_at',
            ])
            ->selectSub(
                DB::table('media')
                    ->select('url')
                    ->where('mediable_type', SupplierMaterialListing::class)
                    ->whereColumn('mediable_id', 'listings.id')
                    ->orderBy('id')
                    ->limit(1),
                'photo_url'
            )
            ->latest('listings.created_at')
            ->limit(12)
            ->get();

        $reviewStatuses = DB::table('supplier_material_listings as listings')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'listings.listing_review_status_id')
            ->select(['statuses.key as status_key', 'statuses.value as status'])
            ->selectRaw('COUNT(*) as total')
            ->groupBy('statuses.key', 'statuses.value')
            ->orderBy('statuses.value')
            ->get();

        $reviewStatusCounts = $reviewStatuses->pluck('total', 'status_key');
        $postedListingsCount = (int) ($reviewStatusCounts['pending'] ?? 0)
            + (int) ($reviewStatusCounts['published'] ?? 0);

        return [
            'posted_listings_count' => $postedListingsCount,
            'metrics' => [
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
                ['label' => 'Suppliers represented', 'value' => DB::table('supplier_material_listings')->distinct()->count('supplier_profile_id')],
                ['label' => 'Materials listed', 'value' => DB::table('supplier_material_listings')->distinct()->count('material_catalog_id')],
                ['label' => 'Awaiting review', 'value' => (int) ($reviewStatusCounts['pending'] ?? 0)],
            ],
            'columns' => ['Material', 'Supplier', 'Unit price', 'Review status', 'Availability', 'Listed'],
            'rows' => $listings->map(fn ($listing) => [
                $listing->material_name,
                $listing->supplier_name,
                $listing->unit_price === null ? null : (float) $listing->unit_price,
                $listing->review_status ?: '—',
                $listing->availability_status ?: '—',
                $listing->created_at,
                $listing->id,
                $listing->rejection_reason,
                $listing->photo_url,
            ]),
            'summary' => $reviewStatuses->map(fn ($status) => [
                'key' => $status->status_key,
                'label' => $status->status,
                'value' => (int) $status->total,
            ]),
            'empty' => 'No supplier listings are available to monitor.',
        ];
    }

    public function removeListing(int $listingId, int $adminUserId, string $reason): bool
    {
        return $this->setReviewStatus($listingId, $adminUserId, 'rejected', $reason);
    }

    public function approveListing(int $listingId, int $adminUserId): bool
    {
        return $this->setReviewStatus($listingId, $adminUserId, 'approved', null);
    }

    private function setReviewStatus(int $listingId, int $adminUserId, string $statusKey, ?string $reason): bool
    {
        return DB::transaction(function () use ($listingId, $adminUserId, $statusKey, $reason) {
            $statusId = DB::table('master_data_items as items')
                ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('items.key', $statusKey)
                ->value('items.id');

            abort_unless($statusId, 409, "The {$statusKey} listing status is not configured.");

            $listing = DB::table('supplier_material_listings as listings')
                ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
                ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
                ->where('listings.id', $listingId)
                ->first(['suppliers.user_id', 'materials.material_name']);

            abort_unless($listing, 404, 'Supplier material listing not found.');

            DB::table('supplier_material_listings')
                ->where('id', $listingId)
                ->update([
                    'listing_review_status_id' => $statusId,
                    'reviewed_by' => $adminUserId,
                    'reviewed_at' => now(),
                    'rejection_reason' => $reason,
                    'updated_at' => now(),
                ]);

            DB::table('notifications')->insert([
                'user_id' => $listing->user_id,
                'notification_type_id' => $statusId,
                'title' => $statusKey === 'approved' ? 'Material listing approved' : 'Material listing rejected',
                'message' => $statusKey === 'approved'
                    ? "Your material listing \"{$listing->material_name}\" was approved and is now available in the marketplace."
                    : "Your material listing \"{$listing->material_name}\" was rejected. Reason: {$reason}",
                'related_type' => 'supplier_material_listing',
                'related_id' => $listingId,
                'created_at' => now(),
            ]);

            return true;
        });
    }
}
