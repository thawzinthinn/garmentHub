<?php

namespace App\Services;

use App\Repositories\SupplierMaterialRequestRepository;

class SupplierMaterialRequests extends Common
{
    private readonly SupplierMaterialRequestRepository $requests;

    public function __construct(SupplierMaterialRequestRepository $requests)
    {
        parent::__construct($requests);
        $this->requests = $requests;
    }

    public function getIndexData(): array
    {
        $data = $this->requests->supplierRfqData((int) request()->user()->getKey());

        return [
            'incomingRfqRequests' => $data['incoming'],
            'quotationHistory' => $data['history'],
            'supplierPayments' => $data['payments'],
        ];
    }
}
