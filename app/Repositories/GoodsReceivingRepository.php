<?php

namespace App\Repositories;

use App\Contracts\GoodsReceivingInterface;
use App\Models\GoodsReceipt;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsReceivingRepository extends BaseRepository implements GoodsReceivingInterface
{
    public function __construct()
    {
        parent::__construct('Quotation');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->model->newQuery()
            ->where('supplier_transfer_status', 'transferred')
            ->whereNull('business_received_at')
            ->whereIn('id', $this->employeeQuotationIds((int) auth()->id()))
            ->latest('id')
            ->paginate(10);
    }

    public function transferredRequestsForEmployee(int $employeeId): array
    {
        $requests = $this->requestQuery($employeeId)->orderByDesc('quotations.supplier_transferred_at')->get([
            'quotations.id', 'quotations.quotation_number', 'quotations.total_amount',
            'quotations.supplier_transferred_at', 'quotations.supplier_transfer_note',
            'quotations.business_received_at', 'quotations.business_receipt_status', 'quotations.business_receipt_note',
            'rfqs.rfq_number', 'rfqs.required_date', 'rfqs.delivery_address',
            'businesses.business_name', 'suppliers.first_name as supplier_first_name',
            'suppliers.middle_name as supplier_middle_name', 'suppliers.last_name as supplier_last_name',
        ]);

        if ($requests->isEmpty()) {
            return [];
        }

        $items = DB::table('quotation_items as quote_items')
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
                'quote_items.quotation_id', 'quote_items.id as quotation_item_id', 'quote_items.rfq_item_id', 'materials.material_name', 'quote_items.offered_quantity',
                'quote_items.unit_price', 'quote_items.total_amount', 'units.unit_symbol', 'units.unit_name',
                'colors.id as color_id', 'colors.color_name', 'colors.color_code',
            ])->groupBy('quotation_id');

        $receiptRecords = DB::table('rfq_goods_receipts')->whereIn('quotation_id', $requests->pluck('id'))
            ->get(['id', 'quotation_id', 'decision', 'received_at'])->keyBy('quotation_id');
        $receiptLines = DB::table('rfq_goods_receipt_items as receipt_items')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'receipt_items.goods_receipt_id')
            ->whereIn('receipts.quotation_id', $requests->pluck('id'))
            ->get([
                'receipts.quotation_id', 'receipt_items.quotation_item_id', 'receipt_items.order_quantity',
                'receipt_items.received_quantity', 'receipt_items.rejected_quantity', 'receipt_items.accepted_quantity',
                'receipt_items.rejection_reason', 'receipt_items.previous_stock', 'receipt_items.new_stock',
            ])->keyBy(fn ($item): string => $item->quotation_id . ':' . $item->quotation_item_id);

        return $requests->map(function ($request) use ($items, $receiptRecords, $receiptLines): array {
            $supplier = trim(implode(' ', array_filter([
                $request->supplier_first_name, $request->supplier_middle_name, $request->supplier_last_name,
            ])));

            return [
                'id' => (int) $request->id,
                'reference' => $request->rfq_number ?: $request->quotation_number,
                'business' => $request->business_name ?: 'Your business',
                'supplier' => $supplier ?: 'Supplier',
                'delivery_date' => $request->required_date,
                'delivery_address' => $request->delivery_address,
                'transferred_at' => $request->supplier_transferred_at,
                'transfer_note' => $request->supplier_transfer_note,
                'received_at' => $request->business_received_at,
                'receipt_status' => $request->business_receipt_status ?: ($request->business_received_at ? 'accepted' : 'pending'),
                'receipt_note' => $request->business_receipt_note,
                'receipt_recorded_at' => $receiptRecords->get($request->id)?->received_at,
                'items' => ($items->get($request->id) ?? collect())
                    ->groupBy('rfq_item_id')
                    ->map(function ($rows) use ($receiptLines, $request): array {
                        $item = $rows->first();

                        return [
                            'quotation_item_id' => (int) $item->quotation_item_id,
                            'name' => $item->material_name,
                            'quantity' => (float) $item->offered_quantity,
                            'order_quantity' => (float) $item->offered_quantity,
                            'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                            'amount' => (float) ($item->total_amount ?? $item->offered_quantity * $item->unit_price),
                            'colors' => $rows->whereNotNull('color_id')->unique('color_id')->map(fn ($color): array => [
                                'name' => $color->color_name,
                                'code' => $color->color_code,
                            ])->values()->all(),
                            'receipt' => $receiptLines->get($request->id . ':' . $item->quotation_item_id)
                                ? (array) $receiptLines->get($request->id . ':' . $item->quotation_item_id)
                                : null,
                        ];
                    })->values()->all(),
            ];
        })->all();
    }

    public function canReceive(int $quotationId, int $employeeId): bool
    {
        return $this->requestQuery($employeeId)->where('quotations.id', $quotationId)->exists();
    }

    public function recordReceipt(int $quotationId, int $employeeId, array $received, array $rejected, array $reasons, ?string $note): void
    {
        DB::transaction(function () use ($quotationId, $employeeId, $received, $rejected, $reasons, $note): void {
            $quotation = $this->requestQuery($employeeId)
                ->where('quotations.id', $quotationId)
                ->lockForUpdate()
                ->first([
                    'quotations.id', 'quotations.business_received_at', 'quotations.business_receipt_status',
                    DB::raw('COALESCE(businesses.owner_user_id, rfqs.created_by) as business_owner_id'),
                    'rfqs.business_id',
                ]);

            abort_unless($quotation, 404);

            if ($quotation->business_received_at !== null || $quotation->business_receipt_status !== null) {
                throw ValidationException::withMessages(['receipt' => 'This delivery has already been recorded.']);
            }

            $orderLines = DB::table('quotation_items')
                ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quotation_items.rfq_item_id')
                ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
                ->where('quotation_items.quotation_id', $quotationId)
                ->lockForUpdate()
                ->get([
                    'quotation_items.id', 'quotation_items.offered_quantity', 'quotation_items.measurement_unit_id',
                    'requested_items.material_catalog_id', 'materials.material_name',
                ]);
            abort_if($orderLines->isEmpty(), 422, 'This transfer has no material lines to receive.');

            $lineIds = $orderLines->pluck('id')->map(fn ($id): string => (string) $id)->sort()->values()->all();
            $receivedIds = collect(array_keys($received))->map(fn ($id): string => (string) $id)->sort()->values()->all();
            $rejectedIds = collect(array_keys($rejected))->map(fn ($id): string => (string) $id)->sort()->values()->all();
            if ($receivedIds !== $lineIds || $rejectedIds !== $lineIds) {
                throw ValidationException::withMessages([
                    'received_quantity' => 'Enter received and rejected quantities for every transferred material line.',
                ]);
            }

            $receivedTotal = $rejectedTotal = $acceptedTotal = $orderedTotal = 0.0;
            $itemRows = [];
            $activeMaterialStatusId = null;

            foreach ($orderLines as $line) {
                $ordered = (float) $line->offered_quantity;
                $lineReceived = (float) $received[$line->id];
                $lineRejected = (float) $rejected[$line->id];
                $lineAccepted = $lineReceived - $lineRejected;
                $reason = trim((string) ($reasons[$line->id] ?? ''));

                if ($lineReceived > $ordered + 0.0005) {
                    throw ValidationException::withMessages([
                        "received_quantity.{$line->id}" => 'Received quantity cannot exceed the ordered quantity.',
                    ]);
                }
                if ($lineRejected > $lineReceived + 0.0005) {
                    throw ValidationException::withMessages([
                        "rejected_quantity.{$line->id}" => 'Rejected quantity cannot exceed the received quantity.',
                    ]);
                }
                if ($lineRejected > 0 && $reason === '') {
                    throw ValidationException::withMessages([
                        "rejection_reason.{$line->id}" => 'Add a reason for rejecting this material quantity.',
                    ]);
                }

                $receivedTotal += $lineReceived;
                $rejectedTotal += $lineRejected;
                $acceptedTotal += $lineAccepted;
                $orderedTotal += $ordered;
                $previousStock = null;
                $newStock = null;

                if ($lineReceived > 0) {
                    $rawMaterial = RawMaterial::query()
                        ->where('business_owner_id', (int) $quotation->business_owner_id)
                        ->where('material_catalog_id', (int) $line->material_catalog_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $rawMaterial) {
                        $activeMaterialStatusId ??= DB::table('master_data_items as items')
                            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                            ->where('categories.key', 'status')
                            ->where('items.key', 'active')
                            ->value('items.id');
                        abort_unless($activeMaterialStatusId, 500, 'Active material status is not configured.');

                        $rawMaterial = RawMaterial::query()->create([
                            'business_id' => $quotation->business_id,
                            'business_owner_id' => (int) $quotation->business_owner_id,
                            'material_catalog_id' => (int) $line->material_catalog_id,
                            'material_code' => 'RM' . str_pad((string) $line->material_catalog_id, 8, '0', STR_PAD_LEFT),
                            'material_name' => $line->material_name,
                            'measurement_unit_id' => (int) $line->measurement_unit_id,
                            'material_status_id' => (int) $activeMaterialStatusId,
                            'recent_stock' => 0,
                            'total_stock' => 0,
                        ]);
                    }

                    $previousStock = (float) $rawMaterial->total_stock;
                    $newStock = $previousStock + $lineReceived;
                    $rawMaterial->forceFill([
                        'business_id' => $rawMaterial->business_id ?: $quotation->business_id,
                        'recent_stock' => $lineReceived,
                        'total_stock' => $newStock,
                    ])->save();
                }

                $itemRows[] = [
                    'quotation_item_id' => (int) $line->id,
                    'order_quantity' => $ordered,
                    'received_quantity' => $lineReceived,
                    'rejected_quantity' => $lineRejected,
                    'accepted_quantity' => $lineAccepted,
                    'rejection_reason' => $reason ?: null,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                ];
            }

            if ($receivedTotal <= 0) {
                throw ValidationException::withMessages([
                    'received_quantity' => 'Record at least one received unit before saving this receipt.',
                ]);
            }

            $decision = $acceptedTotal <= 0
                ? 'rejected'
                : ($rejectedTotal > 0
                    ? 'partially_accepted'
                    : ($receivedTotal + 0.0005 >= $orderedTotal ? 'accepted' : 'partially_received'));
            $receivedAt = now();

            $receipt = GoodsReceipt::query()->create([
                'quotation_id' => $quotationId,
                'business_owner_id' => (int) $quotation->business_owner_id,
                'received_by' => $employeeId,
                'decision' => $decision,
                'received_at' => $receivedAt,
                'notes' => $note,
            ]);
            $receipt->items()->createMany($itemRows);

            DB::table('quotations')->where('id', $quotationId)->update([
                'business_receipt_status' => $decision,
                'business_received_at' => $receivedAt,
                'business_received_by' => $employeeId,
                'business_receipt_note' => $note,
                'updated_at' => now(),
            ]);
        });
    }

    public function reviewDamageReport(int $receiptId, int $ownerUserId, ?string $note): void
    {
        DB::transaction(function () use ($receiptId, $ownerUserId, $note): void {
            $receipt = DB::table('rfq_goods_receipts as receipts')
                ->where('receipts.id', $receiptId)
                ->where('receipts.business_owner_id', $ownerUserId)
                ->lockForUpdate()
                ->first(['receipts.id', 'receipts.damage_reviewed_at']);

            abort_unless($receipt, 404);

            $hasRejectedItems = DB::table('rfq_goods_receipt_items')
                ->where('goods_receipt_id', $receiptId)
                ->where('rejected_quantity', '>', 0)
                ->exists();
            abort_unless($hasRejectedItems, 422, 'This receipt has no damaged or rejected materials to review.');

            if ($receipt->damage_reviewed_at !== null) {
                throw ValidationException::withMessages(['damage_review' => 'This damage report has already been reviewed.']);
            }

            DB::table('rfq_goods_receipts')->where('id', $receiptId)->update([
                'damage_reviewed_at' => now(),
                'damage_reviewed_by' => $ownerUserId,
                'damage_review_note' => $note,
                'updated_at' => now(),
            ]);
        });
    }

    public function historyForBusinessOwner(int $ownerUserId): array
    {
        $receipts = DB::table('rfq_goods_receipts as receipts')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'recipients.supplier_profile_id')
            ->leftJoin('users as receivers', 'receivers.id', '=', 'receipts.received_by')
            ->where('receipts.business_owner_id', $ownerUserId)
            ->orderByDesc('receipts.received_at')
            ->get([
                'receipts.id', 'receipts.decision', 'receipts.received_at', 'receipts.notes',
                'receipts.supplier_delivery_response', 'receipts.supplier_delivery_response_note',
                'receipts.supplier_delivery_response_at', 'receipts.supplier_remaining_expected_date',
                'receipts.damage_reviewed_at', 'receipts.damage_review_note',
                'rfqs.rfq_number', 'suppliers.supplier_name',
                'receivers.first_name as receiver_first_name', 'receivers.middle_name as receiver_middle_name',
                'receivers.last_name as receiver_last_name',
            ]);

        $items = DB::table('rfq_goods_receipt_items as receipt_items')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'receipt_items.goods_receipt_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quote_items.measurement_unit_id')
            ->leftJoin('supplier_material_listings as listings', function ($join): void {
                $join->on('listings.material_catalog_id', '=', 'requested_items.material_catalog_id')
                    ->on('listings.supplier_profile_id', '=', 'recipients.supplier_profile_id');
            })
            ->leftJoin('supplier_material_listing_colors as listing_colors', 'listing_colors.supplier_material_listing_id', '=', 'listings.id')
            ->leftJoin('colors', 'colors.id', '=', 'listing_colors.color_id')
            ->whereIn('receipt_items.goods_receipt_id', $receipts->pluck('id'))
            ->orderBy('materials.material_name')
            ->get([
                'receipt_items.goods_receipt_id', 'quote_items.id as quotation_item_id', 'receipt_items.order_quantity',
                'receipt_items.received_quantity', 'receipt_items.rejected_quantity', 'receipt_items.accepted_quantity',
                'receipt_items.rejection_reason', 'receipt_items.previous_stock', 'receipt_items.new_stock',
                'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                'colors.id as color_id', 'colors.color_name', 'colors.color_code',
            ])->groupBy('goods_receipt_id');

        $history = $receipts->map(function ($receipt) use ($items): array {
            return [
                'id' => (int) $receipt->id,
                'is_replacement' => false,
                'rfq_number' => $receipt->rfq_number,
                'supplier' => $receipt->supplier_name,
                'decision' => $receipt->decision,
                'received_at' => $receipt->received_at,
                'receiver' => trim(implode(' ', array_filter([
                    $receipt->receiver_first_name, $receipt->receiver_middle_name, $receipt->receiver_last_name,
                ]))),
                'notes' => $receipt->notes,
                'supplier_response' => $receipt->supplier_delivery_response,
                'supplier_response_note' => $receipt->supplier_delivery_response_note,
                'supplier_response_at' => $receipt->supplier_delivery_response_at,
                'supplier_expected_remaining_date' => $receipt->supplier_remaining_expected_date,
                'damage_reviewed_at' => $receipt->damage_reviewed_at,
                'damage_review_note' => $receipt->damage_review_note,
                'items' => ($items->get($receipt->id) ?? collect())->groupBy('quotation_item_id')->map(function ($rows): array {
                    $item = $rows->first();

                    return [
                        'name' => $item->material_name,
                        'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                        'order_quantity' => (float) $item->order_quantity,
                        'received_quantity' => (float) $item->received_quantity,
                        'rejected_quantity' => (float) $item->rejected_quantity,
                        'accepted_quantity' => (float) $item->accepted_quantity,
                        'rejection_reason' => $item->rejection_reason,
                        'previous_stock' => $item->previous_stock === null ? null : (float) $item->previous_stock,
                        'new_stock' => $item->new_stock === null ? null : (float) $item->new_stock,
                        'colors' => $rows->whereNotNull('color_id')->unique('color_id')->map(fn ($color): array => [
                            'name' => $color->color_name,
                            'code' => $color->color_code,
                        ])->values()->all(),
                    ];
                })->values()->all(),
            ];
        });

        $replacementDeliveries = DB::table('rfq_damage_replacement_deliveries as deliveries')
            ->join('rfq_goods_receipts as original_receipts', 'original_receipts.id', '=', 'deliveries.goods_receipt_id')
            ->join('quotations', 'quotations.id', '=', 'original_receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('supplier_profiles as suppliers', 'suppliers.id', '=', 'deliveries.supplier_profile_id')
            ->leftJoin('users as receivers', 'receivers.id', '=', 'deliveries.received_by')
            ->where('deliveries.business_owner_id', $ownerUserId)
            ->where('deliveries.status', 'received')
            ->orderByDesc('deliveries.received_at')
            ->get([
                'deliveries.id', 'deliveries.reference', 'deliveries.received_at', 'deliveries.supplier_note',
                'deliveries.goods_receipt_id', 'rfqs.rfq_number', 'suppliers.supplier_name',
                'receivers.first_name as receiver_first_name', 'receivers.middle_name as receiver_middle_name',
                'receivers.last_name as receiver_last_name',
            ]);

        if ($replacementDeliveries->isNotEmpty()) {
            $replacementItems = DB::table('rfq_damage_replacement_delivery_items as replacement_items')
                ->join('rfq_goods_receipt_items as receipt_items', 'receipt_items.id', '=', 'replacement_items.goods_receipt_item_id')
                ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_items.quotation_item_id')
                ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
                ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
                ->leftJoin('measurement_units as units', 'units.id', '=', 'quote_items.measurement_unit_id')
                ->whereIn('replacement_items.delivery_id', $replacementDeliveries->pluck('id'))
                ->orderBy('materials.material_name')
                ->get([
                    'replacement_items.delivery_id', 'replacement_items.sent_quantity',
                    'replacement_items.received_quantity', 'replacement_items.accepted_quantity',
                    'replacement_items.rejected_quantity', 'replacement_items.rejection_reason',
                    'replacement_items.previous_stock', 'replacement_items.new_stock',
                    'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                ])->groupBy('delivery_id');

            $replacementHistory = $replacementDeliveries->map(function ($delivery) use ($replacementItems): array {
                return [
                    'id' => (int) $delivery->id,
                    'is_replacement' => true,
                    'reference' => $delivery->reference,
                    'rfq_number' => $delivery->rfq_number,
                    'supplier' => $delivery->supplier_name ?: 'Supplier',
                    'decision' => 'replacement_received',
                    'received_at' => $delivery->received_at,
                    'receiver' => trim(implode(' ', array_filter([
                        $delivery->receiver_first_name, $delivery->receiver_middle_name, $delivery->receiver_last_name,
                    ]))),
                    'notes' => $delivery->supplier_note,
                    'supplier_response' => null,
                    'supplier_response_note' => null,
                    'supplier_response_at' => null,
                    'supplier_expected_remaining_date' => null,
                    'damage_reviewed_at' => $delivery->received_at,
                    'damage_review_note' => null,
                    'items' => ($replacementItems->get($delivery->id) ?? collect())->map(fn ($item): array => [
                        'name' => $item->material_name,
                        'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                        'order_quantity' => (float) $item->sent_quantity,
                        'received_quantity' => (float) $item->received_quantity,
                        'rejected_quantity' => (float) $item->rejected_quantity,
                        'accepted_quantity' => (float) $item->accepted_quantity,
                        'rejection_reason' => $item->rejection_reason,
                        'previous_stock' => $item->previous_stock === null ? null : (float) $item->previous_stock,
                        'new_stock' => $item->new_stock === null ? null : (float) $item->new_stock,
                        'colors' => [],
                    ])->values()->all(),
                ];
            });

            $history = $history->concat($replacementHistory);
        }

        return $history->sortByDesc('received_at')->values()->all();
    }

    private function employeeQuotationIds(int $employeeId)
    {
        return $this->requestQuery($employeeId)->select('quotations.id');
    }

    private function requestQuery(int $employeeId)
    {
        return DB::table('quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('supplier_profiles', 'supplier_profiles.id', '=', 'recipients.supplier_profile_id')
            ->leftJoin('users as suppliers', 'suppliers.id', '=', 'supplier_profiles.user_id')
            ->where('quotations.supplier_transfer_status', 'transferred')
            ->whereExists(function ($query) use ($employeeId): void {
                $query->selectRaw('1')
                    ->from('business_access_requests as access_requests')
                    ->join('master_data_items as access_statuses', 'access_statuses.id', '=', 'access_requests.request_status_id')
                    ->join('master_data_categories as access_categories', 'access_categories.id', '=', 'access_statuses.master_data_category_id')
                    ->where('access_requests.user_id', $employeeId)
                    ->where('access_categories.key', 'status')
                    ->where('access_statuses.key', 'approved')
                    ->where(function ($membership) {
                        $membership->whereColumn('access_requests.business_id', 'rfqs.business_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'businesses.owner_user_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'rfqs.created_by');
                    });
            });
    }
}
