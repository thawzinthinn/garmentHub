<?php

namespace App\Contracts;

interface RawMaterialInterface extends BaseInterface
{
    public function stockBalancesForEmployee(int $employeeId): array;

    public function inventoryOverviewForOwner(int $ownerId): array;

    public function stockHistoryForEmployee(int $employeeId, ?int $materialId = null, array $filters = []): array;
}
