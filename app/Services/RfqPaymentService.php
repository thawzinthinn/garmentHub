<?php

namespace App\Services;

use App\Repositories\RfqPaymentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RfqPaymentService
{
    public function __construct(private readonly RfqPaymentRepository $payments)
    {
    }

    public function record(int $rfqId, int $quotationId, int $userId, array $data, UploadedFile $screenshot): int
    {
        $quotation = $this->payments->quotationForRfq($rfqId, $quotationId);
        abort_unless($quotation, 422, 'Quotation does not belong to this RFQ.');
        $path = $screenshot->store("rfq-payment-proofs/{$rfqId}", 'public');

        return $this->payments->create([
            'rfq_id' => $rfqId, 'quotation_id' => $quotationId,
            'supplier_profile_id' => $quotation->supplier_profile_id,
            'created_by' => $userId, 'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'transaction_reference' => $data['transaction_reference'] ?? null,
            'paid_at' => $data['paid_at'], 'screenshot_path' => $path,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function review(int $paymentId, int $userId, string $status, ?string $response): void
    {
        $supplierId = $this->payments->supplierProfileId($userId);
        abort_unless($supplierId, 403, 'Supplier profile not found.');
        abort_unless($this->payments->review($paymentId, $supplierId, $status, $response, $userId), 404, 'Pending payment record not found.');
    }
}
