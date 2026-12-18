<?php

namespace App\Contracts;

interface ProductionPlanInterface extends BaseInterface
{
    public function approvedEmployees(int $ownerUserId): array;

    public function productsForOwner(int $ownerUserId): array;

    public function rawMaterialsForOwner(int $ownerUserId): array;

    public function createAssignedPlan(int $ownerUserId, array $data): \App\Models\AssignedProductionPlan;

    public function updateForOwner(int $planId, int $ownerUserId, array $data): \App\Models\AssignedProductionPlan;

    public function findForOwner(int $planId, int $ownerUserId): \App\Models\AssignedProductionPlan;

    public function findForUser(int $planId, int $userId): \App\Models\AssignedProductionPlan;

    public function plansForOwner(int $ownerUserId): array;

    public function finishedGoodsForOwner(int $ownerUserId): array;

    public function respondToFinishedGoodsTransfer(int $planId, int $ownerUserId, string $decision): void;

    public function plansForEmployee(int $employeeId): array;

    public function deleteForOwner(int $planId, int $ownerUserId): void;

    public function recordDailyOutput(int $planId, int $employeeId, string $workDate, int $quantity): void;

    public function materialUsageForEmployee(int $employeeId): array;

    public function recordMaterialUsage(int $planId, int $employeeId, int $materialIndex, float $quantity, string $usedOn, ?string $notes): void;

    public function recordProductionProgress(int $planId, int $employeeId, ?string $workDate, ?int $outputQuantity, ?string $usedOn, array $materialUsage, ?string $notes, array $stockSelections = []): void;

    public function productionReportData(int $employeeId): array;
}
