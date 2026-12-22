<?php

namespace App\Contracts;

interface SalesRecordInterface extends BaseInterface
{
    public function dashboardData(int $ownerId): array;

    public function availableVariantsForOwner(int $ownerId): array;

    public function createSale(int $ownerId, int $userId, array $data): void;
}
