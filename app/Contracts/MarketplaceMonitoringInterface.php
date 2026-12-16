<?php

namespace App\Contracts;

interface MarketplaceMonitoringInterface extends BaseInterface
{
    public function marketplaceMonitoringData(): array;

    public function removeListing(int $listingId, int $adminUserId, string $reason): bool;

    public function approveListing(int $listingId, int $adminUserId): bool;
}
