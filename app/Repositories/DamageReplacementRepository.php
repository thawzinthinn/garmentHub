<?php

namespace App\Repositories;

use App\Contracts\DamageReplacementInterface;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DamageReplacementRepository implements DamageReplacementInterface
{
    public function damageReportsForSupplier(int $supplierUserId): array
    {
        $supplierProfileId = $this->supplierProfileId($supplierUserId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        return DB::table('rfq_goods_receipts as receipts')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->whereNotNull('receipts.damage_reviewed_at')
            ->whereExists(function ($query): void {
                $query->selectRaw('1')->from('rfq_goods_receipt_items as rejected_items')
                    ->whereColumn('rejected_items.goods_receipt_id', 'receipts.id')
                    ->where('rejected_items.rejected_quantity', '>', 0);
            })
            ->orderByDesc('receipts.damage_reviewed_at')
            ->get([
                'receipts.id', 'receipts.quotation_id', 'receipts.business_owner_id', 'receipts.decision',
                'receipts.received_at', 'receipts.notes', 'receipts.damage_reviewed_at', 'receipts.damage_review_note',
                'rfqs.rfq_number', 'businesses.business_name',
            ])
            ->map(fn ($row): array => $this->supplierReportDetails($row, $supplierProfileId))
            ->all();
    }

    public function damageReportForSupplier(int $receiptId, int $supplierUserId): ?array
    {
        return collect($this->damageReportsForSupplier($supplierUserId))->firstWhere('id', $receiptId);
    }

    public function createReplacementDelivery(int $receiptId, int $supplierUserId, array $quantities, ?string $note): void
    {
        $supplierProfileId = $this->supplierProfileId($supplierUserId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        DB::transaction(function () use ($receiptId, $supplierUserId, $supplierProfileId, $quantities, $note): void {
            $receipt = DB::table('rfq_goods_receipts as receipts')
                ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
                ->where('receipts.id', $receiptId)
                ->where('recipients.supplier_profile_id', $supplierProfileId)
                ->whereNotNull('receipts.damage_reviewed_at')
                ->lockForUpdate()
                ->first(['receipts.id', 'receipts.business_owner_id']);
            abort_unless($receipt, 404);

            $lines = DB::table('rfq_goods_receipt_items as receipt_items')
                ->leftJoin('rfq_damage_replacement_delivery_items as delivery_items', 'delivery_items.goods_receipt_item_id', '=', 'receipt_items.id')
                ->leftJoin('rfq_damage_replacement_deliveries as deliveries', function ($join): void {
                    $join->on('deliveries.id', '=', 'delivery_items.delivery_id');
                })
                ->where('receipt_items.goods_receipt_id', $receiptId)
                ->where('receipt_items.rejected_quantity', '>', 0)
                ->groupBy('receipt_items.id', 'receipt_items.rejected_quantity')
                ->get([
                    'receipt_items.id', 'receipt_items.rejected_quantity',
                    DB::raw('COALESCE(SUM(delivery_items.accepted_quantity), 0) as already_accepted'),
                    DB::raw("COALESCE(SUM(CASE WHEN deliveries.status = 'sent' THEN delivery_items.sent_quantity ELSE 0 END), 0) as in_transit"),
                ]);

            $lineIds = $lines->pluck('id')->map(fn ($id): string => (string) $id)->all();
            foreach (array_keys($quantities) as $id) {
                if (! in_array((string) $id, $lineIds, true)) {
                    throw ValidationException::withMessages(['quantities' => 'A replacement item is not part of this damage report.']);
                }
            }

            $deliveryLines = [];
            foreach ($lines as $line) {
                $quantity = (float) ($quantities[$line->id] ?? 0);
                $remaining = max((float) $line->rejected_quantity - (float) $line->already_accepted - (float) $line->in_transit, 0);
                if ($quantity > $remaining + 0.0005) {
                    throw ValidationException::withMessages([
                        "quantities.{$line->id}" => 'Replacement quantity exceeds the outstanding damaged quantity.',
                    ]);
                }
                if ($quantity > 0) {
                    $deliveryLines[] = ['goods_receipt_item_id' => (int) $line->id, 'sent_quantity' => $quantity];
                }
            }

            if ($deliveryLines === []) {
                throw ValidationException::withMessages(['quantities' => 'Enter at least one replacement quantity.']);
            }

            $deliveryId = DB::table('rfq_damage_replacement_deliveries')->insertGetId([
                'goods_receipt_id' => $receiptId,
                'business_owner_id' => (int) $receipt->business_owner_id,
                'supplier_profile_id' => $supplierProfileId,
                'reference' => 'RPL-' . Str::upper(Str::random(12)),
                'status' => 'ready_to_transfer',
                'supplier_note' => $note,
                'shipped_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('rfq_damage_replacement_delivery_items')->insert(array_map(
                fn (array $line): array => $line + [
                    'delivery_id' => $deliveryId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                $deliveryLines
            ));
        });
    }

    public function transferReplacementDelivery(int $deliveryId, int $supplierUserId): int
    {
        $supplierProfileId = $this->supplierProfileId($supplierUserId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        return DB::transaction(function () use ($deliveryId, $supplierUserId, $supplierProfileId): int {
            $delivery = DB::table('rfq_damage_replacement_deliveries as deliveries')
                ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'deliveries.goods_receipt_id')
                ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
                ->where('deliveries.id', $deliveryId)
                ->where('deliveries.supplier_profile_id', $supplierProfileId)
                ->whereNotNull('receipts.damage_reviewed_at')
                ->lockForUpdate()
                ->first(['deliveries.id', 'deliveries.status', 'deliveries.goods_receipt_id']);
            abort_unless($delivery, 404);

            if ($delivery->status !== 'ready_to_transfer') {
                throw ValidationException::withMessages(['delivery' => 'This replacement shipment has already been transferred or received.']);
            }

            DB::table('rfq_damage_replacement_deliveries')->where('id', $deliveryId)->update([
                'status' => 'transferred',
                'transferred_by' => $supplierUserId,
                'transferred_at' => now(),
                'shipped_at' => now(),
                'updated_at' => now(),
            ]);

            return (int) $delivery->goods_receipt_id;
        });
    }

    public function replacementDeliveriesForEmployee(int $employeeId): array
    {
        $deliveries = $this->employeeDeliveryQuery($employeeId)
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'deliveries.supplier_profile_id')
            ->whereIn('deliveries.status', ['transferred', 'received'])
            ->orderByDesc('deliveries.shipped_at')
            ->get([
                'deliveries.id', 'deliveries.reference', 'deliveries.status', 'deliveries.supplier_note',
                'deliveries.shipped_at', 'deliveries.transferred_at', 'deliveries.received_at', 'deliveries.received_by',
                'employee_rfqs.rfq_number', 'suppliers.supplier_name',
            ]);

        if ($deliveries->isEmpty()) {
            return [];
        }

        $items = DB::table('rfq_damage_replacement_delivery_items as delivery_items')
            ->join('rfq_damage_replacement_deliveries as deliveries', 'deliveries.id', '=', 'delivery_items.delivery_id')
            ->join('rfq_goods_receipt_items as receipt_items', 'receipt_items.id', '=', 'delivery_items.goods_receipt_item_id')
            ->join('quotation_items', 'quotation_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items', 'rfq_items.id', '=', 'quotation_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'rfq_items.material_catalog_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quotation_items.measurement_unit_id')
            ->whereIn('delivery_items.delivery_id', $deliveries->pluck('id'))
            ->get([
                'delivery_items.id', 'delivery_items.delivery_id', 'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                'delivery_items.sent_quantity', 'delivery_items.received_quantity', 'delivery_items.accepted_quantity',
                'delivery_items.rejected_quantity', 'delivery_items.rejection_reason',
            ])->groupBy('delivery_id');

        return $deliveries->map(fn ($delivery): array => [
            'id' => (int) $delivery->id,
            'reference' => $delivery->reference,
            'status' => $delivery->status,
            'supplier' => $delivery->supplier_name,
            'rfq_number' => $delivery->rfq_number,
            'supplier_note' => $delivery->supplier_note,
            'shipped_at' => $delivery->shipped_at,
            'transferred_at' => $delivery->transferred_at,
            'received_at' => $delivery->received_at,
            'items' => ($items->get($delivery->id) ?? collect())->map(fn ($item): array => [
                'id' => (int) $item->id,
                'name' => $item->material_name,
                'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                'sent_quantity' => (float) $item->sent_quantity,
                'received_quantity' => (float) $item->received_quantity,
                'accepted_quantity' => (float) $item->accepted_quantity,
                'rejected_quantity' => (float) $item->rejected_quantity,
                'rejection_reason' => $item->rejection_reason,
            ])->values()->all(),
        ])->all();
    }

    public function recordReplacementReceipt(int $deliveryId, int $employeeId, array $received, array $rejected, array $reasons): void
    {
        DB::transaction(function () use ($deliveryId, $employeeId, $received, $rejected, $reasons): void {
            $delivery = $this->employeeDeliveryQuery($employeeId)
                ->where('deliveries.id', $deliveryId)
                ->lockForUpdate()
                ->first([
                    'deliveries.id', 'deliveries.status', 'deliveries.business_owner_id',
                    DB::raw('employee_rfqs.business_id as business_id'),
                ]);
            abort_unless($delivery, 404);

            if ($delivery->status !== 'transferred') {
                throw ValidationException::withMessages(['delivery' => 'This replacement delivery has already been received.']);
            }

            $items = DB::table('rfq_damage_replacement_delivery_items as delivery_items')
                ->join('rfq_goods_receipt_items as receipt_items', 'receipt_items.id', '=', 'delivery_items.goods_receipt_item_id')
                ->join('quotation_items', 'quotation_items.id', '=', 'receipt_items.quotation_item_id')
                ->join('rfq_items', 'rfq_items.id', '=', 'quotation_items.rfq_item_id')
                ->join('material_catalog as materials', 'materials.id', '=', 'rfq_items.material_catalog_id')
                ->where('delivery_items.delivery_id', $deliveryId)
                ->lockForUpdate()
                ->get([
                    'delivery_items.id', 'delivery_items.sent_quantity', 'rfq_items.material_catalog_id',
                    'quotation_items.measurement_unit_id', 'materials.material_name',
                ]);
            $itemIds = $items->pluck('id')->map(fn ($id): string => (string) $id)->sort()->values()->all();
            if ($itemIds !== collect(array_keys($received))->map(fn ($id): string => (string) $id)->sort()->values()->all()
                || $itemIds !== collect(array_keys($rejected))->map(fn ($id): string => (string) $id)->sort()->values()->all()) {
                throw ValidationException::withMessages(['received_quantity' => 'Enter received and rejected quantities for every replacement item.']);
            }

            foreach ($items as $item) {
                $receivedQuantity = (float) $received[$item->id];
                $rejectedQuantity = (float) $rejected[$item->id];
                $reason = trim((string) ($reasons[$item->id] ?? ''));
                if ($receivedQuantity > (float) $item->sent_quantity + 0.0005 || $rejectedQuantity > $receivedQuantity + 0.0005) {
                    throw ValidationException::withMessages(['received_quantity' => 'Received and rejected quantities cannot exceed the shipment quantities.']);
                }
                if ($rejectedQuantity > 0 && $reason === '') {
                    throw ValidationException::withMessages(["rejection_reason.{$item->id}" => 'Add a reason for rejecting this replacement quantity.']);
                }

                $acceptedQuantity = $receivedQuantity - $rejectedQuantity;
                $previousStock = $newStock = null;
                if ($receivedQuantity > 0) {
                    $rawMaterial = RawMaterial::query()
                        ->where('business_owner_id', (int) $delivery->business_owner_id)
                        ->where('material_catalog_id', (int) $item->material_catalog_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $rawMaterial) {
                        $activeStatusId = DB::table('master_data_items as items')
                            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                            ->where('categories.key', 'status')
                            ->where('items.key', 'active')
                            ->value('items.id');
                        abort_unless($activeStatusId, 500, 'Active material status is not configured.');

                        $rawMaterial = RawMaterial::query()->create([
                            'business_id' => $delivery->business_id,
                            'business_owner_id' => (int) $delivery->business_owner_id,
                            'material_catalog_id' => (int) $item->material_catalog_id,
                            'material_code' => 'RM' . str_pad((string) $item->material_catalog_id, 8, '0', STR_PAD_LEFT),
                            'material_name' => $item->material_name,
                            'measurement_unit_id' => (int) $item->measurement_unit_id,
                            'material_status_id' => (int) $activeStatusId,
                            'recent_stock' => 0,
                            'total_stock' => 0,
                        ]);
                    }

                    $previousStock = (float) $rawMaterial->total_stock;
                    $newStock = $previousStock + $receivedQuantity;
                    $rawMaterial->forceFill([
                        'business_id' => $rawMaterial->business_id ?: $delivery->business_id,
                        'recent_stock' => $receivedQuantity,
                        'total_stock' => $newStock,
                    ])->save();
                }

                DB::table('rfq_damage_replacement_delivery_items')->where('id', $item->id)->update([
                    'received_quantity' => $receivedQuantity,
                    'rejected_quantity' => $rejectedQuantity,
                    'accepted_quantity' => $acceptedQuantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'rejection_reason' => $reason ?: null,
                    'updated_at' => now(),
                ]);
            }

            DB::table('rfq_damage_replacement_deliveries')->where('id', $deliveryId)->update([
                'status' => 'received',
                'received_by' => $employeeId,
                'received_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    private function supplierReportDetails(object $receipt, int $supplierProfileId): array
    {
        $lines = DB::table('rfq_goods_receipt_items as receipt_items')
            ->join('quotation_items', 'quotation_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items', 'rfq_items.id', '=', 'quotation_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'rfq_items.material_catalog_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quotation_items.measurement_unit_id')
            ->leftJoin('rfq_damage_replacement_delivery_items as delivery_items', 'delivery_items.goods_receipt_item_id', '=', 'receipt_items.id')
            ->leftJoin('rfq_damage_replacement_deliveries as deliveries', 'deliveries.id', '=', 'delivery_items.delivery_id')
            ->where('receipt_items.goods_receipt_id', $receipt->id)
            ->where('receipt_items.rejected_quantity', '>', 0)
            ->groupBy('receipt_items.id', 'materials.material_name', 'units.unit_symbol', 'units.unit_name', 'receipt_items.rejected_quantity', 'receipt_items.rejection_reason')
            ->get([
                'receipt_items.id', 'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                'receipt_items.rejected_quantity', 'receipt_items.rejection_reason',
                DB::raw('COALESCE(SUM(delivery_items.accepted_quantity), 0) as already_accepted'),
                DB::raw("COALESCE(SUM(CASE WHEN deliveries.status = 'sent' THEN delivery_items.sent_quantity ELSE 0 END), 0) as in_transit"),
            ])->map(fn ($line): array => [
                'id' => (int) $line->id,
                'name' => $line->material_name,
                'unit' => $line->unit_symbol ?: $line->unit_name ?: '',
                'rejected_quantity' => (float) $line->rejected_quantity,
                'rejection_reason' => $line->rejection_reason,
                'accepted_replacement_quantity' => (float) $line->already_accepted,
                'in_transit_quantity' => (float) $line->in_transit,
                'remaining_quantity' => max((float) $line->rejected_quantity - (float) $line->already_accepted - (float) $line->in_transit, 0),
            ])->all();

        $deliveries = DB::table('rfq_damage_replacement_deliveries')
            ->where('goods_receipt_id', $receipt->id)
            ->where('supplier_profile_id', $supplierProfileId)
            ->orderByDesc('shipped_at')
            ->get(['id', 'reference', 'status', 'supplier_note', 'created_at', 'shipped_at', 'transferred_at', 'received_at']);

        $deliveryItems = $deliveries->isEmpty() ? collect() : DB::table('rfq_damage_replacement_delivery_items as delivery_items')
            ->join('rfq_goods_receipt_items as receipt_items', 'receipt_items.id', '=', 'delivery_items.goods_receipt_item_id')
            ->join('quotation_items', 'quotation_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items', 'rfq_items.id', '=', 'quotation_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'rfq_items.material_catalog_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'quotation_items.measurement_unit_id')
            ->whereIn('delivery_items.delivery_id', $deliveries->pluck('id'))
            ->get([
                'delivery_items.delivery_id', 'materials.material_name', 'units.unit_symbol', 'units.unit_name',
                'delivery_items.sent_quantity', 'delivery_items.received_quantity', 'delivery_items.accepted_quantity', 'delivery_items.rejected_quantity',
            ])->groupBy('delivery_id');

        return [
            'id' => (int) $receipt->id,
            'quotation_id' => (int) $receipt->quotation_id,
            'business_owner_id' => (int) $receipt->business_owner_id,
            'rfq_number' => $receipt->rfq_number,
            'business_name' => $receipt->business_name ?: 'Business buyer',
            'decision' => $receipt->decision,
            'received_at' => $receipt->received_at,
            'owner_note' => $receipt->damage_review_note,
            'requested_at' => $receipt->damage_reviewed_at,
            'lines' => $lines,
            'deliveries' => $deliveries->map(fn ($delivery): array => [
                'id' => (int) $delivery->id,
                'reference' => $delivery->reference,
                'status' => $delivery->status,
                'supplier_note' => $delivery->supplier_note,
                'created_at' => $delivery->created_at,
                'shipped_at' => $delivery->shipped_at,
                'transferred_at' => $delivery->transferred_at,
                'received_at' => $delivery->received_at,
                'items' => ($deliveryItems->get($delivery->id) ?? collect())->map(fn ($item): array => [
                    'name' => $item->material_name,
                    'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
                    'sent_quantity' => (float) $item->sent_quantity,
                    'received_quantity' => (float) $item->received_quantity,
                    'accepted_quantity' => (float) $item->accepted_quantity,
                    'rejected_quantity' => (float) $item->rejected_quantity,
                ])->all(),
            ])->all(),
        ];
    }

    private function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');

        return $id === null ? null : (int) $id;
    }

    private function employeeDeliveryQuery(int $employeeId)
    {
        return DB::table('rfq_damage_replacement_deliveries as deliveries')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'deliveries.goods_receipt_id')
            ->join('quotations as employee_quotations', 'employee_quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as employee_recipients', 'employee_recipients.id', '=', 'employee_quotations.rfq_recipient_id')
            ->join('rfqs as employee_rfqs', 'employee_rfqs.id', '=', 'employee_recipients.rfq_id')
            ->leftJoin('businesses as employee_businesses', 'employee_businesses.id', '=', 'employee_rfqs.business_id')
            ->where(function ($scope) use ($employeeId): void {
                $scope->where(function ($ownHistory) use ($employeeId): void {
                    $ownHistory->where('receipts.received_by', $employeeId)
                        ->whereNotExists(function ($assignments): void {
                            $assignments->selectRaw('1')
                                ->from('employee_task_assignments')
                                ->whereColumn('employee_task_assignments.task_id', 'deliveries.id')
                                ->where('employee_task_assignments.task_type', 'replacement_delivery');
                        });
                })
                    ->orWhereExists(function ($query) use ($employeeId): void {
                        $query->selectRaw('1')
                            ->from('employee_task_assignments as assignments')
                            ->whereColumn('assignments.task_id', 'deliveries.id')
                            ->whereColumn('assignments.business_owner_id', 'deliveries.business_owner_id')
                            ->where('assignments.task_type', 'replacement_delivery')
                            ->where('assignments.employee_id', $employeeId)
                            ->whereExists(function ($membership) use ($employeeId): void {
                                $membership->selectRaw('1')
                                    ->from('business_access_requests as access_requests')
                                    ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
                                    ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                                    ->where('access_requests.user_id', $employeeId)
                                    ->where('categories.key', 'status')
                                    ->where('statuses.key', 'approved')
                                    ->where(function ($business) {
                                        $business->whereColumn('access_requests.business_id', 'employee_rfqs.business_id')
                                            ->orWhereColumn('access_requests.business_owner_id', 'employee_businesses.owner_user_id')
                                            ->orWhereColumn('access_requests.business_owner_id', 'employee_rfqs.created_by');
                                    });
                            });
                    });
            });
    }
}
