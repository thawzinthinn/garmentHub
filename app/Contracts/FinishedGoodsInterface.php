<?php

namespace App\Contracts;

interface FinishedGoodsInterface extends BaseInterface
{
    public function finishedGoodsDataForEmployee(int $employeeId): array;
    public function productHistoryForEmployee(int $employeeId, string $productKey): ?array;

    public function transferCompletedPlan(int $planId, int $employeeId): void;
}
