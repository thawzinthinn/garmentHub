<?php

namespace App\Services;

use App\Contracts\RfqInterface;
use App\Models\Rfq;
use App\Models\SupplierMaterialListing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Rfqs extends Common
{
    protected RfqInterface $rfqRepository;
    public function __construct(RfqInterface $rfqRepository)
    {
        parent::__construct($rfqRepository);

        $this->rfqRepository = $rfqRepository;
    }

    public function getIndexData(): array
    {
        return [
            ...$this->rfqRepository->businessOwnerRfqData((int) Auth::id()),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function paymentPageData(int $rfqId, int $ownerUserId, string $roleSlug): array
    {
        $rfq = collect($this->rfqRepository->businessOwnerRfqData($ownerUserId)['ownerRfqs'])
            ->firstWhere('id', $rfqId);
        abort_unless($rfq, 404);

        $quotation = collect($rfq['quotations'])->first(function (array $quote): bool {
            $available = (float) ($quote['total_amount'] ?? 0)
                - (float) ($quote['paid_amount'] ?? 0)
                - (float) ($quote['pending_amount'] ?? 0);

            return $available > 0.009;
        });
        abort_unless($quotation, 404);

        $quotation['available_amount'] = max(
            0,
            (float) $quotation['total_amount']
                - (float) $quotation['paid_amount']
                - (float) $quotation['pending_amount']
        );

        return [
            'rfq' => $rfq,
            'quotation' => $quotation,
            'roleSlug' => $roleSlug,
        ];
    }

    public function create(array $data): Model
    {
        $items = Arr::pull($data, 'items', []);
        Arr::forget($data, 'address_details');
        $data['rfq_number'] = 'RFQ-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5));
        $data['created_by'] = Auth::id();
        $data['request_date'] = now();

        return DB::transaction(function () use ($data, $items): Rfq {
            $data['rfq_status_id'] = $this->pendingStatusId('order-status');
            /** @var Rfq $rfq */
            $rfq = $this->rfqRepository->create($data);
            $this->syncMarketplaceItems($rfq, $items);

            return $rfq->load(['business', 'creator', 'status', 'items', 'recipients']);
        });
    }

    public function update(int $id, array $data): Model
    {
        $hasItems = \array_key_exists('items', $data);
        $items = Arr::pull($data, 'items', []);

        return DB::transaction(function () use (
            $id,
            $data,
            $hasItems,
            $items
        ): Rfq {
            /** @var Rfq $rfq */
            $rfq = $this->rfqRepository->update($id, $data);

            if ($hasItems) {
                $this->syncMarketplaceItems($rfq, $items);
            }

            return $rfq->load(['business', 'creator', 'status', 'items', 'recipients']);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            /** @var Rfq $rfq */
            $rfq = $this->rfqRepository->findById($id);

            $hasPurchaseOrder = DB::table('purchase_orders as orders')
                ->join('quotations as quotes', 'quotes.id', '=', 'orders.quotation_id')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotes.rfq_recipient_id')
                ->where('recipients.rfq_id', $rfq->id)
                ->exists();

            abort_if($hasPurchaseOrder, 409, 'This RFQ cannot be deleted because it has a purchase order.');

            $recipientIds = DB::table('rfq_recipients')->where('rfq_id', $rfq->id)->pluck('id');
            $hasSupplierQuotation = DB::table('quotations')
                ->whereIn('rfq_recipient_id', $recipientIds)
                ->exists();
            abort_if(
                $hasSupplierQuotation,
                409,
                'This RFQ cannot be deleted after a supplier submits a quotation.'
            );

            $hasConfirmedPayment = DB::table('rfq_payment_transactions')
                ->where('rfq_id', $rfq->id)
                ->where('status', 'paid')
                ->exists();
            abort_if(
                $hasConfirmedPayment,
                409,
                'This RFQ cannot be deleted after its payment has been confirmed.'
            );

            $quotationIds = DB::table('quotations')->whereIn('rfq_recipient_id', $recipientIds)->pluck('id');
            $itemIds = DB::table('rfq_items')->where('rfq_id', $rfq->id)->pluck('id');

            // Remove children with restrictive foreign keys before their parents.
            DB::table('quotation_items')->whereIn('quotation_id', $quotationIds)->delete();
            DB::table('quotations')->whereIn('id', $quotationIds)->delete();
            DB::table('rfq_items')->whereIn('id', $itemIds)->delete();
            DB::table('rfq_recipients')->whereIn('id', $recipientIds)->delete();

            return $this->rfqRepository->delete($rfq->id);
        });
    }

    private function syncMarketplaceItems(Rfq $rfq, array $items): void
    {
        $listingIds = collect($items)
            ->pluck('listing_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
        $listings = SupplierMaterialListing::query()
            ->with('material')
            ->whereIn('id', $listingIds)
            ->get()
            ->keyBy('id');

        abort_unless($listings->count() === $listingIds->count(), 422, 'One or more selected listings are no longer available.');

        $itemSyncData = [];
        $recipientSyncData = [];
        $estimatedTotal = 0.0;
        $hasPricesForEveryItem = true;
        $pendingResponseStatusId = $this->pendingStatusId('status');
        $existingRecipients = $rfq->recipients()->get()->keyBy('id');

        foreach ($items as $index => $item) {
            $listing = $listings->get((int) $item['listing_id']);
            $materialCatalogId = (int) $listing->getAttribute('material_catalog_id');
            $measurementUnitId = (int) ($listing->material?->measurement_unit_id ?? 0);
            abort_unless($measurementUnitId > 0, 422, 'A selected material has no measurement unit configured.');

            $availableStock = $listing->minimum_order_quantity;
            if ($availableStock !== null && (float) $item['requested_quantity'] > (float) $availableStock + 0.0001) {
                throw ValidationException::withMessages([
                    "items.{$index}.requested_quantity" => 'Requested quantity exceeds available stock (' . number_format((float) $availableStock, 3) . ').',
                ]);
            }

            if ($listing->unit_price === null) {
                $hasPricesForEveryItem = false;
            } else {
                $estimatedTotal += (float) $item['requested_quantity'] * (float) $listing->unit_price;
            }

            $itemSyncData[$materialCatalogId] = [
                'requested_quantity' => $item['requested_quantity'],
                'measurement_unit_id' => $measurementUnitId,
                'unit_price' => $listing->unit_price,
                'specifications' => $item['specifications'] ?? null,
            ];

            $supplierProfileId = (int) $listing->getAttribute('supplier_profile_id');
            $existingPivot = $existingRecipients->get($supplierProfileId)?->pivot;

            $recipientSyncData[$supplierProfileId] = [
                'response_status_id' => $existingPivot?->response_status_id ?? $pendingResponseStatusId,
                'sent_at' => $existingPivot?->sent_at ?? now(),
                'responded_at' => $existingPivot?->responded_at,
            ];
        }

        $rfq->items()->sync($itemSyncData);
        $rfq->recipients()->sync($recipientSyncData);
        $rfq->update([
            'total_amount' => $hasPricesForEveryItem ? round($estimatedTotal, 2) : null,
        ]);
    }

    private function pendingStatusId(string $categoryKey): int
    {
        $statusId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', $categoryKey)
            ->where('items.key', 'pending')
            ->value('items.id');

        abort_unless($statusId, 500, "The pending status is not configured for '{$categoryKey}'.");

        return (int) $statusId;
    }
}
