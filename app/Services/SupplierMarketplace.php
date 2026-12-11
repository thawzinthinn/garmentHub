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
}
