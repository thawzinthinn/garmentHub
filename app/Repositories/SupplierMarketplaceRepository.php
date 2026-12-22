<?php

namespace App\Repositories;

use App\Contracts\SupplierMarketplaceInterface;
use App\Models\SupplierProfile;
use App\Models\SupplierMaterialListing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

    public function publicLandingPageData(): array
    {
        $suppliers = SupplierProfile::query()
            ->with([
                'user:id,first_name,middle_name,last_name,email,phone',
                'user.media',
            ])
            ->withCount(['materialListings as material_listings_count' => fn ($listings) =>
                $listings->whereDoesntHave('reviewStatus', fn ($status) => $status->where('key', 'rejected'))
            ])
            ->whereHas('status', fn ($status) => $status->where('key', 'active'))
            ->latest()
            ->take(6)
            ->get();

        return [
            'suppliers' => $suppliers,
            'supplierCount' => SupplierProfile::query()
                ->whereHas('status', fn ($status) => $status->where('key', 'active'))
                ->count(),
            'materialCount' => SupplierMaterialListing::query()
                ->whereHas('supplierProfile.status', fn ($status) => $status->where('key', 'active'))
                ->whereHas('reviewStatus', fn ($status) => $status->where('key', 'approved'))
                ->count(),
        ];
    }

    public function publicSupplierProfiles(?string $search = null)
    {
        return SupplierProfile::query()
            ->with([
                'user:id,first_name,middle_name,last_name,email,phone',
                'user.media',
                'user.addresses' => fn ($addresses) => $addresses
                    ->with(['country', 'state', 'district', 'township', 'ward', 'street'])
                    ->orderByDesc('is_default')
                    ->latest(),
            ])
            ->whereHas('status', fn ($status) => $status->where('key', 'active'))
            ->withCount(['materialListings as material_listings_count' => fn ($listings) =>
                $listings->whereDoesntHave('reviewStatus', fn ($status) => $status->where('key', 'rejected'))
            ])
            ->when($search, function ($profiles) use ($search): void {
                $profiles->where(function ($query) use ($search): void {
                    $query->where('supplier_name', 'like', "%{$search}%")
                        ->orWhere('supplier_code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();
    }

    public function featuredPublicMaterialListings(): Collection
    {
        return $this->publicMaterialListingsQuery()
            ->latest()
            ->limit(4)
            ->get();
    }

    public function publicMaterialListingPageData(?string $search = null, ?string $category = null): array
    {
        $listings = $this->publicMaterialListingsQuery()
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($matches) use ($search): void {
                    $matches->whereHas('material', fn ($material) => $material->where('material_name', 'like', "%{$search}%"))
                        ->orWhereHas('supplierProfile', fn ($supplier) => $supplier->where('supplier_name', 'like', "%{$search}%"))
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, fn ($query) => $query->whereHas(
                'material.category',
                fn ($materialCategory) => $materialCategory
                    ->where('category_code', $category)
                    ->orWhere('category_name', $category)
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $visibleCategoryIds = DB::table('supplier_material_listings as listings')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
            ->join('master_data_items as supplier_statuses', 'supplier_statuses.id', '=', 'suppliers.supplier_status_id')
            ->join('master_data_items as review_statuses', 'review_statuses.id', '=', 'listings.listing_review_status_id')
            ->join('master_data_categories as review_categories', 'review_categories.id', '=', 'review_statuses.master_data_category_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
            ->where('supplier_statuses.key', 'active')
            ->where('review_categories.key', 'status')
            ->where('review_statuses.key', '!=', 'rejected')
            ->select('materials.material_category_id');

        return [
            'listings' => $listings,
            'categories' => \App\Models\MaterialCategory::query()
                ->whereIn('id', $visibleCategoryIds)
                ->orderBy('category_name')
                ->get(['id', 'category_code', 'category_name']),
        ];
    }

    private function publicMaterialListingsQuery(): Builder
    {
        return SupplierMaterialListing::query()
            ->with([
                'supplierProfile',
                'material.category',
                'material.measurementUnit',
                'media',
                'colors',
                'reviewStatus',
                'availabilityStatus',
            ])
            ->whereHas('supplierProfile.status', fn ($status) => $status->where('key', 'active'))
            ->whereNotExists(fn ($query) => $query->selectRaw('1')
                ->from('master_data_items as rejected_statuses')
                ->join('master_data_categories as rejected_categories', 'rejected_categories.id', '=', 'rejected_statuses.master_data_category_id')
                ->whereColumn('rejected_statuses.id', 'supplier_material_listings.listing_review_status_id')
                ->where('rejected_categories.key', 'status')
                ->where('rejected_statuses.key', 'rejected'));
    }
}
