<?php

namespace App\Services;

use App\Contracts\PurchaseOrderInterface;
use Illuminate\Support\Facades\Auth;

class PurchaseOrders extends Common
{
    private readonly PurchaseOrderInterface $purchaseOrders;

    public function __construct(PurchaseOrderInterface $purchaseOrders)
    {
        parent::__construct($purchaseOrders);
        $this->purchaseOrders = $purchaseOrders;
    }

    public function getIndexData(): array
    {
        return [
            ...$this->purchaseOrders->businessOwnerPurchaseOrderData(
                request(),
                (int) Auth::id()
            ),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function getSupplierIndexData(): array
    {
        return [
            ...$this->purchaseOrders->supplierPurchaseOrderData(request(), (int) Auth::id()),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }
}
