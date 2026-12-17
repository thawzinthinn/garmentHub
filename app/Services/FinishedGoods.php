<?php

namespace App\Services;

use App\Contracts\FinishedGoodsInterface;
use App\Models\ProductionPlanDailyOutput;

class FinishedGoods extends Common
{
    private readonly FinishedGoodsInterface $goods;

    public function __construct(FinishedGoodsInterface $goods)
    {
        parent::__construct($goods);
        $this->goods = $goods;
    }

    public function getModelInstance(): ProductionPlanDailyOutput
    {
        return $this->goods->getModelInstance();
    }

    public function getIndexData(): array
    {
        return $this->goods->finishedGoodsDataForEmployee((int) auth()->id());
    }

    public function productHistoryForEmployee(int $employeeId, string $productKey): ?array
    {
        return $this->goods->productHistoryForEmployee($employeeId, $productKey);
    }

    public function transferCompletedPlan(int $planId, int $employeeId): void
    {
        $this->goods->transferCompletedPlan($planId, $employeeId);
    }
}
