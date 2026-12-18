<?php

namespace App\Services;

use App\Contracts\ProductionPlanInterface;
use App\Models\AssignedProductionPlan;
use Illuminate\Database\Eloquent\Model;

class ProductionPlans
{
    public function __construct(private readonly ProductionPlanInterface $plans) {}

    public function approvedEmployees(int $ownerUserId): array { return $this->plans->approvedEmployees($ownerUserId); }

    public function productsForOwner(int $ownerUserId): array { return $this->plans->productsForOwner($ownerUserId); }

    public function rawMaterialsForOwner(int $ownerUserId): array { return $this->plans->rawMaterialsForOwner($ownerUserId); }

    public function getModelInstance(): AssignedProductionPlan { return $this->plans->getModelInstance(); }

    public function getRelations(): array { return $this->plans->getRelations(); }

    public function allByRole(string $role) { return $this->plans->allByRole($role); }

    public function getIndexData(): array
    {
        $plans = $this->forOwner((int) auth()->id());

        return [
            'plans' => $plans,
            'planSummary' => [
                'total' => count($plans),
                'scheduled' => count(array_filter($plans, fn ($plan) => $plan['status'] === 'scheduled')),
                'in_progress' => count(array_filter($plans, fn ($plan) => $plan['status'] === 'in_progress')),
                'completed' => count(array_filter($plans, fn ($plan) => $plan['status'] === 'completed')),
            ],
        ];
    }

    public function getCreateData(): array
    {
        $ownerId = (int) auth()->id();
        return [
            'employees' => $this->approvedEmployees($ownerId),
            'products' => $this->productsForOwner($ownerId),
            'rawMaterials' => $this->rawMaterialsForOwner($ownerId),
        ];
    }

    public function create(array $data): Model
    {
        return $this->plans->createAssignedPlan((int) auth()->id(), $data);
    }

    public function update(int $id, array $data): Model
    {
        return $this->plans->updateForOwner($id, (int) auth()->id(), $data);
    }

    public function updateResource(int $id, array $data): Model
    {
        return $this->update($id, $data);
    }

    public function findById(int $id): Model
    {
        return $this->plans->findForUser($id, (int) auth()->id());
    }

    public function delete(int $id): bool
    {
        return $this->plans->delete($id);
    }

    public function forOwner(int $ownerUserId): array { return $this->plans->plansForOwner($ownerUserId); }

    public function finishedGoodsForOwner(int $ownerUserId): array { return $this->plans->finishedGoodsForOwner($ownerUserId); }

    public function respondToFinishedGoodsTransfer(int $planId, int $ownerUserId, string $decision): void
    {
        $this->plans->respondToFinishedGoodsTransfer($planId, $ownerUserId, $decision);
    }

    public function forEmployee(int $employeeId): array { return $this->plans->plansForEmployee($employeeId); }

    public function recordDailyOutput(int $planId, int $employeeId, string $workDate, int $quantity): void
    {
        $this->plans->recordDailyOutput($planId, $employeeId, $workDate, $quantity);
    }

    public function materialUsageForEmployee(int $employeeId): array { return $this->plans->materialUsageForEmployee($employeeId); }

    public function recordMaterialUsage(int $planId, int $employeeId, int $materialIndex, float $quantity, string $usedOn, ?string $notes): void
    {
        $this->plans->recordMaterialUsage($planId, $employeeId, $materialIndex, $quantity, $usedOn, $notes);
    }

    public function recordProductionProgress(int $planId, int $employeeId, ?string $workDate, ?int $outputQuantity, ?string $usedOn, array $materialUsage, ?string $notes, array $stockSelections = []): void
    {
        $this->plans->recordProductionProgress($planId, $employeeId, $workDate, $outputQuantity, $usedOn, $materialUsage, $notes, $stockSelections);
    }

    public function productionReportData(int $employeeId): array { return $this->plans->productionReportData($employeeId); }
}
