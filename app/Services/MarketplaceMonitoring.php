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
        ];
    }
}
