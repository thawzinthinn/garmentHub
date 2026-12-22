<?php

namespace App\Services;

use App\Contracts\SalesRecordInterface;

class SalesRecords extends Common
{
    public function __construct(private readonly SalesRecordInterface $sales)
    {
        parent::__construct($sales);
    }

    public function dashboardData(int $ownerId): array
    {
        return $this->sales->dashboardData($ownerId);
    }

    public function availableVariantsForOwner(int $ownerId): array
    {
        return $this->sales->availableVariantsForOwner($ownerId);
    }

    public function createSale(int $ownerId, int $userId, array $data): void
    {
        $this->sales->createSale($ownerId, $userId, $data);
    }
}
