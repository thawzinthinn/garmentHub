<?php

namespace App\Services;

use App\Contracts\MarketplaceMonitoringInterface;

class MarketplaceMonitoring extends Common
{
    private readonly MarketplaceMonitoringInterface $monitoring;

    public function __construct(MarketplaceMonitoringInterface $monitoring)
    {
        parent::__construct($monitoring);
        $this->monitoring = $monitoring;
    }

    public function getIndexData(): array
    {
        return [
            'platformData' => $this->monitoring->marketplaceMonitoringData(),
            'roleSlug' => (string) request()->route('roleSlug', ''),
        ];
    }

    public function removeListing(int $listingId, int $adminUserId, string $reason): void
    {
        $this->monitoring->removeListing($listingId, $adminUserId, $reason);
    }

    public function approveListing(int $listingId, int $adminUserId): void
    {
        $this->monitoring->approveListing($listingId, $adminUserId);
    }
}
