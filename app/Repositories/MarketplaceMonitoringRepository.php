<?php

namespace App\Repositories;

use App\Contracts\MarketplaceMonitoringInterface;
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
                'materials.material_name', 'suppliers.supplier_name', 'listings.unit_price',
                'review_statuses.value as review_status', 'availability_statuses.value as availability_status',
                'listings.created_at',
            ])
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

        return [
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
                $listing->unit_price === null ? '—' : number_format((float) $listing->unit_price, 2),
                $listing->review_status ?: '—',
                $listing->availability_status ?: '—',
                $listing->created_at,
            ]),
            'summary' => $reviewStatuses->map(fn ($status) => [
                'key' => $status->status_key,
                'label' => $status->status,
                'value' => (int) $status->total,
            ]),
            'empty' => 'No supplier listings are available to monitor.',
        ];
    }
}
