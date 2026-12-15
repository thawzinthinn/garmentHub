<?php

namespace App\Contracts;

interface DamageReplacementInterface
{
    public function damageReportsForSupplier(int $supplierUserId): array;

    public function damageReportForSupplier(int $receiptId, int $supplierUserId): ?array;

    public function createReplacementDelivery(int $receiptId, int $supplierUserId, array $quantities, ?string $note): void;

    public function transferReplacementDelivery(int $deliveryId, int $supplierUserId): int;

    public function replacementDeliveriesForEmployee(int $employeeId): array;

    public function recordReplacementReceipt(int $deliveryId, int $employeeId, array $received, array $rejected, array $reasons): void;
}
