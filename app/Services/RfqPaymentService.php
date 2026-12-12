<?php

namespace App\Services;

use App\Repositories\RfqPaymentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RfqPaymentService
{
    public function __construct(private readonly RfqPaymentRepository $payments)
    {
    }

    public function record(int $rfqId, int $quotationId, int $userId, array $data, UploadedFile $screenshot): int
    {
        return DB::transaction(function () use ($rfqId, $quotationId, $userId, $data, $screenshot): int {
            $quotation = $this->payments->quotationForRfq($rfqId, $quotationId, true);
            abort_unless($quotation, 422, 'Quotation does not belong to this RFQ.');
            $allowedMethods = json_decode($quotation->payment_methods ?? '[]', true) ?: [];
            abort_unless(in_array($data['payment_method'], $allowedMethods, true), 422, 'Select a payment account offered with this quotation.');

            $total = (float) ($quotation->total_amount ?? 0);
            $reserved = $this->payments->reservedPaymentAmount($quotationId);
            $available = max(0, $total - $reserved);
            if ((float) $data['amount'] > $available + 0.009) {
                throw ValidationException::withMessages([
                    'amount' => __('Payment exceeds the remaining amount of :amount.', [
                        'amount' => number_format($available, 2),
                    ]),
                ]);
            }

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
        });
    }

    public function review(int $paymentId, int $userId, string $status, ?string $response): void
    {
        $supplierId = $this->payments->supplierProfileId($userId);
        abort_unless($supplierId, 403, 'Supplier profile not found.');
        abort_unless($this->payments->review($paymentId, $supplierId, $status, $response, $userId), 404, 'Pending payment record not found.');
    }
}
