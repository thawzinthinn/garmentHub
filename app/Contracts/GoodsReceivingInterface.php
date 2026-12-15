<?php

namespace App\Contracts;

interface GoodsReceivingInterface extends BaseInterface
{
    public function transferredRequestsForEmployee(int $employeeId): array;

    public function canReceive(int $quotationId, int $employeeId): bool;

    public function recordReceipt(int $quotationId, int $employeeId, array $received, array $rejected, array $reasons, ?string $note): void;

    public function reviewDamageReport(int $receiptId, int $ownerUserId, ?string $note): void;

    public function historyForBusinessOwner(int $ownerUserId): array;
}
