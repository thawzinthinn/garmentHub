<?php

namespace App\Repositories;

use App\Contracts\SupplierMarketplaceInterface;
use App\Models\SupplierMaterialListing;

class SupplierMarketplaceRepository extends BaseRepository implements SupplierMarketplaceInterface
{
    public function __construct()
    {
        parent::__construct('SupplierMaterialListing');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()
            ->with($this->getEagerLoads())
            ->latest()
            ->get();
    }

    public function marketplacePageData(): array
    {
        $listings = SupplierMaterialListing::query()
            ->with($this->getEagerLoads())
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('master_data_items as removed_statuses')
                    ->join('master_data_categories as removed_categories', 'removed_categories.id', '=', 'removed_statuses.master_data_category_id')
                    ->whereColumn('removed_statuses.id', 'supplier_material_listings.listing_review_status_id')
                    ->where('removed_categories.key', 'status')
                    ->where('removed_statuses.key', 'rejected');
            })
            ->latest()
            ->get();

        return [
            'listings' => $listings,
            'suppliers' => $listings->pluck('supplierProfile')->filter()->unique('id')->values(),
            'categories' => $listings->pluck('material.category')->filter()->unique('id')->values(),
        ];
    }
}
