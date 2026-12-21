<?php

namespace App\Services;

use App\Contracts\SupplierMarketplaceInterface;

class SupplierMarketplace extends Common
{
    private readonly SupplierMarketplaceInterface $marketplace;

    public function __construct(SupplierMarketplaceInterface $marketplace)
    {
        parent::__construct($marketplace);
        $this->marketplace = $marketplace;
    }

    public function getIndexData(): array
    {
        return $this->marketplace->marketplacePageData();
    }

    public function getPublicLandingPageData(): array
    {
        return $this->marketplace->publicLandingPageData();
    }

    public function getPublicSupplierProfiles(?string $search = null)
    {
        return $this->marketplace->publicSupplierProfiles($search);
    }

    public function getFeaturedPublicMaterialListings()
    {
        return $this->marketplace->featuredPublicMaterialListings();
    }

    public function getPublicMaterialListingPageData(?string $search = null, ?string $category = null): array
    {
        return $this->marketplace->publicMaterialListingPageData($search, $category);
    }
}
