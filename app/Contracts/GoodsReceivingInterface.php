<?php

namespace App\Contracts;

interface GoodsReceivingInterface extends BaseInterface
{
    public function transferredRequestsForEmployee(int $employeeId): array;

    public function canReceive(int $quotationId, int $employeeId): bool;

    public function recordReceipt(int $quotationId, int $employeeId, array $received, array $rejected, array $reasons, ?string $note, bool $requestSupplierUpdate = false, ?string $supplierUpdateNote = null): void;

    public function historyForBusinessOwner(int $ownerUserId): array;
}
