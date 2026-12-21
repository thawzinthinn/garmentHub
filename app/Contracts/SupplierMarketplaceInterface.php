<?php

namespace App\Contracts;

interface SupplierMarketplaceInterface extends BaseInterface
{
    public function marketplacePageData(): array;

    public function publicLandingPageData(): array;

    public function publicSupplierProfiles(?string $search = null);

    public function featuredPublicMaterialListings(): \Illuminate\Support\Collection;

    public function publicMaterialListingPageData(?string $search = null, ?string $category = null): array;
}
