<?php

namespace App\Contracts;

interface RawMaterialInterface extends BaseInterface
{
    public function stockBalancesForEmployee(int $employeeId): array;
}
