<?php

namespace App\Services;

use App\Repositories\SupplierMaterialRequestRepository;

class SupplierMaterialRequests extends Common
{
    private readonly SupplierMaterialRequestRepository $requests;
    private readonly SupplierPaymentProfileService $paymentProfiles;

    public function __construct(SupplierMaterialRequestRepository $requests, SupplierPaymentProfileService $paymentProfiles)
    {
        parent::__construct($requests);
        $this->requests = $requests;
        $this->paymentProfiles = $paymentProfiles;
    }

    public function getIndexData(): array
    {
        $data = $this->requests->supplierRfqData((int) request()->user()->getKey());

        return [
            'incomingRfqRequests' => $data['incoming'],
            'quotationHistory' => $data['history'],
            'supplierPayments' => $data['payments'],
            'supplierPaymentProfiles' => $this->paymentProfiles->paymentOptionsForUser((int) request()->user()->getKey()),
        ];
    }
}
