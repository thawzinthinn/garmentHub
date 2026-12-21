<?php

namespace App\Repositories;

use App\Contracts\ShipmentDeliveryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentDeliveryRepository extends BaseRepository implements ShipmentDeliveryInterface
{
    public function __construct()
    {
        parent::__construct('Quotation');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        $supplierProfileId = $this->supplierProfileId((int) request()->user()->getKey());
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        return $this->model->newQuery()
            ->whereHas('recipient', fn ($query) => $query->where('supplier_profile_id', $supplierProfileId))
            ->latest('id')
            ->paginate(10);
    }

    public function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');

        return $id === null ? null : (int) $id;
    }

    public function paidMaterialRequests(int $supplierProfileId): array
    {
        $paidTotals = DB::table('rfq_payment_transactions')
            ->select('quotation_id')
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as accepted_amount")
            ->groupBy('quotation_id');

        $requests = DB::table('quotations as quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('users as buyers', 'buyers.id', '=', 'rfqs.created_by')
            ->leftJoin('users as business_owners', 'business_owners.id', '=', 'businesses.owner_user_id')
            ->leftJoin('rfq_goods_receipts as receipts', 'receipts.quotation_id', '=', 'quotations.id')
            ->leftJoin('users as response_users', 'response_users.id', '=', 'receipts.supplier_delivery_response_by')
            ->leftJoinSub($paidTotals, 'paid_totals', 'paid_totals.quotation_id', '=', 'quotations.id')
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->where('quotations.total_amount', '>', 0)
            ->whereRaw('COALESCE(paid_totals.accepted_amount, 0) > 0')
            ->orderByDesc('quotations.submitted_at')
            ->get([
                'quotations.id', 'quotations.quotation_number', 'quotations.total_amount',
                'quotations.supplier_transfer_status', 'quotations.supplier_transferred_at', 'quotations.supplier_transferred_by',
                'quotations.supplier_transfer_note', 'rfqs.id as rfq_id', 'rfqs.rfq_number',
                'rfqs.required_date', 'rfqs.delivery_address', 'businesses.business_name',
                'buyers.first_name', 'buyers.middle_name', 'buyers.last_name',
                DB::raw('COALESCE(business_owners.phone, buyers.phone) as buyer_phone'),
                'paid_totals.accepted_amount',
                'receipts.id as goods_receipt_id', 'receipts.decision as receipt_decision',
                'receipts.received_at', 'receipts.supplier_delivery_response',
                'receipts.supplier_delivery_response_note', 'receipts.supplier_delivery_response_at',
                'receipts.supplier_remaining_expected_date',
                'receipts.damage_reviewed_at', 'receipts.damage_review_note',
                'response_users.first_name as response_first_name', 'response_users.last_name as response_last_name',
            ]);

        if ($requests->isEmpty()) {
            return [];
        }

        $itemsByQuotation = DB::table('quotation_items as quote_items')
            ->join('quotations as item_quotations', 'item_quotations.id', '=', 'quote_items.quotation_id')
            ->join('rfq_recipients as item_recipients', 'item_recipients.id', '=', 'item_quotations.rfq_recipient_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quote_items.measurement_unit_id')
            ->leftJoin('supplier_material_listings as listings', function ($join): void {
                $join->on('listings.material_catalog_id', '=', 'requested_items.material_catalog_id')
                    ->on('listings.supplier_profile_id', '=', 'item_recipients.supplier_profile_id');
            })
            ->leftJoin('supplier_material_listing_colors as listing_colors', 'listing_colors.supplier_material_listing_id', '=', 'listings.id')
            ->leftJoin('colors', 'colors.id', '=', 'listing_colors.color_id')
            ->whereIn('quote_items.quotation_id', $requests->pluck('id'))
            ->orderBy('materials.material_name')
            ->get([
                'quote_items.quotation_id', 'quote_items.rfq_item_id', 'materials.material_name', 'quote_items.offered_quantity',
                'quote_items.unit_price', 'quote_items.total_amount', 'units.unit_symbol', 'units.unit_name',
                'colors.id as color_id', 'colors.color_name', 'colors.color_code',
            ])
            ->groupBy('quotation_id');

        $receiptItemsByReceipt = DB::table('rfq_goods_receipt_items as receipt_items')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'receipt_items.goods_receipt_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quote_items.measurement_unit_id')
            ->whereIn('receipts.quotation_id', $requests->pluck('id'))
            ->orderBy('materials.material_name')
            ->get([
                'receipts.id as goods_receipt_id', 'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                'receipt_items.order_quantity', 'receipt_items.accepted_quantity', 'receipt_items.rejected_quantity',
                'receipt_items.rejection_reason',
            ])
            ->groupBy('goods_receipt_id');

        return $requests->map(function ($request) use ($itemsByQuotation, $receiptItemsByReceipt): array {
            $items = ($itemsByQuotation->get($request->id) ?? collect())
                ->groupBy('rfq_item_id')
                ->map(function ($rows): array {
                    $item = $rows->first();

                    return [
                        'name' => $item->material_name,
                        'quantity' => (float) $item->offered_quantity,
                        'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                        'unit_price' => (float) $item->unit_price,
                        'total' => (float) ($item->total_amount ?? $item->offered_quantity * $item->unit_price),
                        'colors' => $rows->whereNotNull('color_id')->unique('color_id')->map(fn ($color): array => [
                            'name' => $color->color_name,
                            'code' => $color->color_code,
                        ])->values()->all(),
                    ];
                })->values()->all();

            $receiptItems = $request->goods_receipt_id
                ? ($receiptItemsByReceipt->get($request->goods_receipt_id) ?? collect())->map(fn ($item): array => [
                    'name' => $item->material_name,
                    'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                    'accepted_quantity' => (float) $item->accepted_quantity,
                    'rejected_quantity' => (float) $item->rejected_quantity,
                    'received_quantity' => (float) $item->accepted_quantity + (float) $item->rejected_quantity,
                    'order_quantity' => (float) $item->order_quantity,
                    'remaining_quantity' => max((float) $item->order_quantity - (float) $item->accepted_quantity, 0),
                    'rejection_reason' => $item->rejection_reason,
                ])->values()
                : collect();

            $goodsReceipt = $request->goods_receipt_id ? [
                'decision' => $request->receipt_decision,
                'received_at' => $request->received_at,
                'accepted_quantity' => (float) $receiptItems->sum('accepted_quantity'),
                'rejected_quantity' => (float) $receiptItems->sum('rejected_quantity'),
                'remaining_quantity' => (float) $receiptItems->sum('remaining_quantity'),
                'items' => $receiptItems->all(),
                'damage_reviewed_at' => $request->damage_reviewed_at,
                'damage_review_note' => $request->damage_review_note,
                'damage_review_pending' => (float) $receiptItems->sum('rejected_quantity') > 0 && $request->damage_reviewed_at === null,
                'response' => $request->supplier_delivery_response,
                'response_note' => $request->supplier_delivery_response_note,
                'expected_remaining_delivery_date' => $request->supplier_remaining_expected_date,
                'response_at' => $request->supplier_delivery_response_at,
                'response_by' => trim(implode(' ', array_filter([$request->response_first_name, $request->response_last_name]))),
            ] : null;

            $buyerName = trim(implode(' ', array_filter([
                $request->first_name,
                $request->middle_name,
                $request->last_name,
            ])));

            return [
                'id' => (int) $request->id,
                'rfq_ref' => $request->rfq_number,
                'quotation_ref' => $request->quotation_number,
                'buyer' => $request->business_name ?: ($buyerName ?: 'Business buyer'),
                'buyer_phone' => $request->buyer_phone,
                'items' => $items,
                'total_amount' => (float) $request->total_amount,
                'accepted_amount' => (float) $request->accepted_amount,
                'delivery_date' => $request->required_date,
                'delivery_address' => $request->delivery_address,
                'transfer_status' => $request->supplier_transfer_status === 'transferred'
                    ? 'transferred'
                    : 'ready_to_transfer',
                'transferred_at' => $request->supplier_transferred_at,
                'transfer_note' => $request->supplier_transfer_note,
                'goods_receipt' => $goodsReceipt,
            ];
        })->all();
    }

    public function supplierShipment(int $quotationId, int $supplierProfileId): ?array
    {
        foreach ($this->paidMaterialRequests($supplierProfileId) as $shipment) {
            if ($shipment['id'] === $quotationId) {
                return $shipment;
            }
        }

        return null;
    }

    public function respondToGoodsReceipt(int $quotationId, int $supplierProfileId, int $userId, string $response, ?string $expectedDate, ?string $note): void
    {
        DB::transaction(function () use ($quotationId, $supplierProfileId, $userId, $response, $expectedDate, $note): void {
            $receipt = DB::table('rfq_goods_receipts as receipts')
                ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
                ->where('receipts.quotation_id', $quotationId)
                ->where('recipients.supplier_profile_id', $supplierProfileId)
                ->lockForUpdate()
                ->first(['receipts.id', 'receipts.damage_reviewed_at']);

            abort_unless($receipt, 404);

            $remaining = DB::table('rfq_goods_receipt_items')
                ->where('goods_receipt_id', $receipt->id)
                ->get(['order_quantity', 'accepted_quantity'])
                ->sum(fn ($item): float => max((float) $item->order_quantity - (float) $item->accepted_quantity, 0));

            if ($remaining <= 0) {
                throw ValidationException::withMessages(['delivery_response' => 'There is no remaining quantity to respond to.']);
            }

            $hasRejectedItems = DB::table('rfq_goods_receipt_items')
                ->where('goods_receipt_id', $receipt->id)
                ->where('rejected_quantity', '>', 0)
                ->exists();
            if ($hasRejectedItems && $receipt->damage_reviewed_at === null) {
                throw ValidationException::withMessages(['delivery_response' => 'The business owner must review the damage report before you can respond.']);
            }

            DB::table('rfq_goods_receipts')->where('id', $receipt->id)->update([
                'supplier_delivery_response' => $response,
                'supplier_delivery_response_note' => $note,
                'supplier_remaining_expected_date' => $expectedDate,
                'supplier_delivery_response_at' => now(),
                'supplier_delivery_response_by' => $userId,
                'updated_at' => now(),
            ]);
        });
    }

    public function transferPaidRequest(int $quotationId, int $supplierProfileId, int $userId, ?string $note): void
    {
        DB::transaction(function () use ($quotationId, $supplierProfileId, $userId, $note): void {
            $quotation = DB::table('quotations as quotations')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
                ->where('quotations.id', $quotationId)
                ->where('recipients.supplier_profile_id', $supplierProfileId)
                ->lockForUpdate()
                ->first(['quotations.id', 'quotations.total_amount', 'quotations.supplier_transfer_status']);

            abort_unless($quotation, 404);

            if ($quotation->supplier_transfer_status === 'transferred') {
                throw ValidationException::withMessages(['transfer' => 'This paid request has already been marked as transferred.']);
            }

            $acceptedAmount = (float) DB::table('rfq_payment_transactions')
                ->where('quotation_id', $quotationId)
                ->where('status', 'paid')
                ->sum('amount');

            if ($acceptedAmount <= 0) {
                throw ValidationException::withMessages(['transfer' => 'The supplier can transfer this request after accepting a payment.']);
            }

            DB::table('quotations')->where('id', $quotationId)->update([
                'supplier_transfer_status' => 'transferred',
                'supplier_transferred_at' => now(),
                'supplier_transferred_by' => $userId,
                'supplier_transfer_note' => $note,
                'updated_at' => now(),
            ]);
        });
    }
}
