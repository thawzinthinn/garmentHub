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
            ->latest()
            ->get();

        return [
            'listings' => $listings,
            'suppliers' => $listings->pluck('supplierProfile')->filter()->unique('id')->values(),
            'categories' => $listings->pluck('material.category')->filter()->unique('id')->values(),
        ];
    }
}
