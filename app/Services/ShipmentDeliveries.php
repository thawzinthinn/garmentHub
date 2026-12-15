<?php

namespace App\Services;

use App\Contracts\ShipmentDeliveryInterface;
use App\Models\Quotation;
use Illuminate\Database\Eloquent\Model;

class ShipmentDeliveries extends Common
{
    private readonly ShipmentDeliveryInterface $shipments;

    public function __construct(ShipmentDeliveryInterface $shipments)
    {
        parent::__construct($shipments);
        $this->shipments = $shipments;
    }

    public function getModelInstance(): Quotation
    {
        return $this->shipments->getModelInstance();
    }

    public function getIndexData(): array
    {
        $supplierProfileId = $this->shipments->supplierProfileId((int) auth()->id());
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        return [
            'shipments' => $this->shipments->paidMaterialRequests($supplierProfileId),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function transferPaidRequest(int $quotationId, int $userId, ?string $note): void
    {
        $supplierProfileId = $this->shipments->supplierProfileId($userId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        $this->shipments->transferPaidRequest($quotationId, $supplierProfileId, $userId, $note);
    }

    public function respondToGoodsReceipt(int $quotationId, int $userId, string $response, ?string $expectedDate, ?string $note): void
    {
        $supplierProfileId = $this->shipments->supplierProfileId($userId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        $this->shipments->respondToGoodsReceipt($quotationId, $supplierProfileId, $userId, $response, $expectedDate, $note);
    }

    public function getSupplierShipmentDetails(int $quotationId, int $userId): array
    {
        $supplierProfileId = $this->shipments->supplierProfileId($userId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        return $this->shipments->supplierShipment($quotationId, $supplierProfileId) ?? abort(404);
    }

    public function findById(int $id): Model
    {
        return $this->shipments->findById($id);
    }
}
