<?php

namespace App\Contracts;

interface FinishedGoodsInterface extends BaseInterface
{
    public function finishedGoodsDataForEmployee(int $employeeId): array;
}
