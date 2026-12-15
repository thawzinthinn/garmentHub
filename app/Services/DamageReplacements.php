<?php

namespace App\Services;

use App\Contracts\DamageReplacementInterface;

class DamageReplacements
{
    public function __construct(private readonly DamageReplacementInterface $replacements)
    {
    }

    public function supplierReports(int $supplierUserId): array
    {
        return $this->replacements->damageReportsForSupplier($supplierUserId);
    }

    public function supplierDeliveries(int $supplierUserId): array
    {
        return collect($this->supplierReports($supplierUserId))
            ->flatMap(fn (array $report) => collect($report['deliveries'])->map(fn (array $delivery): array => $delivery + [
                'receipt_id' => $report['id'],
                'rfq_number' => $report['rfq_number'],
                'business_name' => $report['business_name'],
                'owner_note' => $report['owner_note'],
            ]))
            ->values()
            ->all();
    }

    public function supplierReport(int $receiptId, int $supplierUserId): array
    {
        return $this->replacements->damageReportForSupplier($receiptId, $supplierUserId) ?? abort(404);
    }

    public function createSupplierDelivery(int $receiptId, int $supplierUserId, array $quantities, ?string $note): void
    {
        $this->replacements->createReplacementDelivery($receiptId, $supplierUserId, $quantities, $note);
    }

    public function transferSupplierDelivery(int $deliveryId, int $supplierUserId): int
    {
        return $this->replacements->transferReplacementDelivery($deliveryId, $supplierUserId);
    }

    public function employeeDeliveries(int $employeeId): array
    {
        return $this->replacements->replacementDeliveriesForEmployee($employeeId);
    }

    public function receiveDelivery(int $deliveryId, int $employeeId, array $received, array $rejected, array $reasons): void
    {
        $this->replacements->recordReplacementReceipt($deliveryId, $employeeId, $received, $rejected, $reasons);
    }
}
