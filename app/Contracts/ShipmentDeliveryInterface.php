<?php

namespace App\Contracts;

interface ShipmentDeliveryInterface extends BaseInterface
{
    public function supplierProfileId(int $userId): ?int;

    public function paidMaterialRequests(int $supplierProfileId): array;

    public function supplierShipment(int $quotationId, int $supplierProfileId): ?array;

    public function transferPaidRequest(int $quotationId, int $supplierProfileId, int $userId, ?string $note): void;

    public function respondToGoodsReceipt(int $quotationId, int $supplierProfileId, int $userId, string $response, ?string $expectedDate, ?string $note): void;
}
