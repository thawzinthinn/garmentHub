<?php

namespace App\Services;

use App\Contracts\ProductionPlanInterface;
use App\Contracts\RawMaterialInterface;
use App\Models\RawMaterial;

class RawMaterials extends Common
{
    private readonly RawMaterialInterface $materials;
    private readonly ProductionPlanInterface $plans;

    public function __construct(RawMaterialInterface $materials, ProductionPlanInterface $plans)
    {
        parent::__construct($materials);
        $this->materials = $materials;
        $this->plans = $plans;
    }

    public function getModelInstance(): RawMaterial
    {
        return $this->materials->getModelInstance();
    }

    public function getIndexData(): array
    {
        $employeeId = (int) auth()->id();

        return [
            'materialStockBalances' => $this->materials->stockBalancesForEmployee($employeeId),
            'materialPlans' => $this->plans->materialUsageForEmployee($employeeId),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function stockBalancesForEmployee(int $employeeId): array
    {
        return $this->materials->stockBalancesForEmployee($employeeId);
    }

    public function inventoryOverviewForOwner(int $ownerId): array
    {
        return $this->materials->inventoryOverviewForOwner($ownerId);
    }

    public function lowStockMaterialsForEmployee(int $employeeId): array
    {
        $materials = collect($this->materials->stockBalancesForEmployee($employeeId));
        $plannedDemand = [];

        foreach ($this->plans->materialUsageForEmployee($employeeId) as $plan) {
            if (($plan['status'] ?? null) === 'completed') {
                continue;
            }

            foreach ($plan['materials'] as $plannedMaterial) {
                $key = $this->materialDemandKey($plannedMaterial['name'] ?? '', $plannedMaterial['unit'] ?? '');
                if ($key === '|') {
                    continue;
                }
                $plannedDemand[$key] = ($plannedDemand[$key] ?? 0.0) + (float) ($plannedMaterial['remaining'] ?? 0);
            }
        }

        return $materials->map(function (array $material) use ($plannedDemand): array {
            $stock = (float) $material['total_stock'];
            $requiredForPlans = (float) ($plannedDemand[$this->materialDemandKey($material['name'], $material['unit'])] ?? 0);
            $planShortage = max(0, $requiredForPlans - $stock);

            return $material + [
                'plan_required' => $requiredForPlans,
                'plan_shortage' => $planShortage,
            ];
        })->filter(fn (array $material): bool => $material['total_stock'] < 50 || $material['plan_shortage'] > 0)
            ->values()->all();
    }

    private function materialDemandKey(string $name, string $unit): string
    {
        return mb_strtolower(trim($name)) . '|' . mb_strtolower(trim($unit));
    }

    public function stockHistoryForEmployee(int $employeeId, ?int $materialId = null, array $filters = []): array
    {
        return $this->materials->stockHistoryForEmployee($employeeId, $materialId, $filters);
    }
}
