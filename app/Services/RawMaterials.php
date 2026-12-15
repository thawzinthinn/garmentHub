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

    public function stockHistoryForEmployee(int $employeeId, ?int $materialId = null, array $filters = []): array
    {
        return $this->materials->stockHistoryForEmployee($employeeId, $materialId, $filters);
    }
}
