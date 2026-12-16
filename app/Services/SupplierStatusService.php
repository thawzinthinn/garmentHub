<?php

namespace App\Services;

use App\Repositories\SupplierStatusRepository;

class SupplierStatusService
{
    public function __construct(private readonly SupplierStatusRepository $suppliers)
    {
    }

    public function update(int $supplierId, string $status): void
    {
        $statusId = $this->suppliers->statusId($status);
        abort_unless($statusId, 409, 'The requested supplier status is not configured.');
        abort_unless($this->suppliers->update($supplierId, $statusId), 404);
    }
}
