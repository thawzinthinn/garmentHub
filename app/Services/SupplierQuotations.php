<?php

namespace App\Services;

use App\Repositories\SupplierQuotationRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SupplierQuotations
{
    public function __construct(
        private readonly SupplierQuotationRepository $quotations,
        private readonly SupplierPaymentProfileService $paymentProfiles
    )
    {
    }

    public function submit(int $userId, array $data): array
    {
        $supplierId = $this->quotations->supplierProfileId($userId);
        abort_unless($supplierId, 403, 'Supplier profile not found.');

        return DB::transaction(function () use ($supplierId, $userId, $data): array {
            $paymentData = $this->paymentProfiles->quotationPaymentDataForUser(
                $userId,
                $data['payment_profile_ids']
            );
            $data = array_merge($data, $paymentData);

            $recipient = $this->quotations->recipient((int) $data['rfq_recipient_id'], (int) $data['rfq_id'], $supplierId, true);
            abort_unless($recipient, 404, 'This RFQ was not sent to your supplier account.');

            $item = $this->quotations->rfqItem((int) $data['rfq_item_id'], (int) $data['rfq_id']);
            abort_unless($item, 422, 'The selected material is not part of this RFQ.');
            abort_unless((int) $item->measurement_unit_id === (int) $data['measurement_unit_id'], 422, 'The quotation unit must match the requested unit.');
            abort_unless($this->quotations->canQuoteMaterial($supplierId, (int) $item->material_catalog_id), 403, 'You cannot quote this material.');

            $offeredQuantity = (float) $data['offered_quantity'];
            if ($offeredQuantity > (float) $item->requested_quantity + 0.0001) {
                throw ValidationException::withMessages([
                    'offered_quantity' => 'Offered quantity cannot exceed the business owner requested quantity.',
                ]);
            }

            $stock = $this->quotations->listingStock($supplierId, (int) $item->material_catalog_id, true);
            if ($stock !== null && $offeredQuantity > $stock + 0.0001) {
                throw ValidationException::withMessages([
                    'offered_quantity' => 'Offered quantity exceeds your available stock.',
                ]);
            }

            $unitPrice = $item->unit_price !== null
                ? (float) $item->unit_price
                : $this->quotations->listingUnitPrice($supplierId, (int) $item->material_catalog_id);
            abort_unless($unitPrice !== null && $unitPrice > 0, 422, 'This material has no supplier listing price.');

            $pendingStatusId = $this->quotations->statusId('pending');
            $existing = $this->quotations->quotation((int) $recipient->id, true);
            abort_unless(!$existing || (int) $existing->quotation_status_id === $pendingStatusId, 409, 'This quotation is no longer open for updates.');

            $quotationData = $data + [
                'quotation_status_id' => $pendingStatusId,
                'quotation_number' => 'QUO-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
            ];
            $quotationId = $this->quotations->saveQuotation($existing ? (int) $existing->id : null, $quotationData, (int) $recipient->id);
            $quotationItemData = array_merge($data, [
                'unit_price' => $unitPrice,
                'offered_quantity' => $offeredQuantity,
            ]);
            $totals = $this->quotations->saveItem($quotationId, $quotationItemData);
            $this->quotations->markResponded((int) $recipient->id);

            return [
                'id' => $quotationId,
                'quotation_number' => $this->quotations->quotationNumber($quotationId),
                ...$totals,
            ];
        });
    }

    public function decline(int $userId, int $recipientId, string $reason): void
    {
        $supplierId = $this->quotations->supplierProfileId($userId);
        abort_unless($supplierId, 403, 'Supplier profile not found.');

        $recipient = $this->quotations->recipientForSupplier($recipientId, $supplierId);
        abort_unless($recipient, 404, 'This RFQ was not sent to your supplier account.');
        abort_if($this->quotations->hasQuotation($recipientId), 409, 'A quotation has already been submitted for this RFQ.');

        $this->quotations->declineRecipient($recipientId, $this->quotations->statusId('rejected'), $reason);
    }

}
