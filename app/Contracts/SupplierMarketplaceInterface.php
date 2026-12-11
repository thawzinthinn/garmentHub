<?php

namespace App\Contracts;

interface SupplierMarketplaceInterface extends BaseInterface
{
    public function marketplacePageData(): array;
}
