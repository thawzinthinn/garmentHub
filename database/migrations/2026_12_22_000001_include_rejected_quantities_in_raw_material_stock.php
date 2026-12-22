<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->reconcileStock(includeRejected: true);
    }

    public function down(): void
    {
        $this->reconcileStock(includeRejected: false);
    }

    private function reconcileStock(bool $includeRejected): void
    {
        DB::transaction(function () use ($includeRejected): void {
            $events = $this->stockEvents();
            $activeStatusId = null;

            foreach ($events->groupBy(fn (array $event): string => $event['owner_id'] . ':' . $event['material_catalog_id']) as $materialEvents) {
                $materialEvents = $materialEvents
                    ->sortBy(fn (array $event): string => $event['occurred_at'] . ':' . $event['source_order'] . ':' . str_pad((string) $event['id'], 12, '0', STR_PAD_LEFT))
                    ->values();
                $first = $materialEvents->first();
                $rawMaterial = DB::table('raw_materials')
                    ->where('business_owner_id', $first['owner_id'])
                    ->where('material_catalog_id', $first['material_catalog_id'])
                    ->first();

                if ($includeRejected && ! $rawMaterial) {
                    $activeStatusId ??= DB::table('master_data_items as items')
                        ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                        ->where('categories.key', 'status')
                        ->where('items.key', 'active')
                        ->value('items.id');
                    abort_unless($activeStatusId, 500, 'Active material status is not configured.');

                    $rawMaterialId = DB::table('raw_materials')->insertGetId([
                        'business_id' => $first['business_id'],
                        'business_owner_id' => $first['owner_id'],
                        'material_catalog_id' => $first['material_catalog_id'],
                        'material_code' => 'RM' . str_pad((string) $first['material_catalog_id'], 8, '0', STR_PAD_LEFT),
                        'material_name' => $first['material_name'],
                        'measurement_unit_id' => $first['measurement_unit_id'],
                        'material_status_id' => $activeStatusId,
                        'recent_stock' => 0,
                        'total_stock' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $stock = 0.0;

                    foreach ($materialEvents as $event) {
                        $previousStock = $stock;
                        $stock += $event['received_quantity'];
                        DB::table($event['table'])->where('id', $event['id'])->update([
                            'previous_stock' => $previousStock,
                            'new_stock' => $stock,
                        ]);
                    }

                    DB::table('raw_materials')->where('id', $rawMaterialId)->update([
                        'recent_stock' => $materialEvents->last()['received_quantity'],
                        'total_stock' => $stock,
                        'updated_at' => now(),
                    ]);
                    continue;
                }

                if (! $rawMaterial) {
                    continue;
                }

                $rejectedTotal = 0.0;
                $lastStockQuantity = 0.0;
                foreach ($materialEvents as $event) {
                    if ($includeRejected) {
                        if ($event['previous_stock'] !== null) {
                            DB::table($event['table'])->where('id', $event['id'])
                                ->update(['previous_stock' => $event['previous_stock'] + $rejectedTotal]);
                        }
                        if ($event['new_stock'] !== null) {
                            DB::table($event['table'])->where('id', $event['id'])
                                ->update(['new_stock' => $event['new_stock'] + $rejectedTotal + $event['rejected_quantity']]);
                        }
                        $lastStockQuantity = $event['received_quantity'];
                    } else {
                        if ($event['accepted_quantity'] <= 0) {
                            DB::table($event['table'])->where('id', $event['id'])
                                ->update(['previous_stock' => null, 'new_stock' => null]);
                        } else {
                            if ($event['previous_stock'] !== null) {
                                DB::table($event['table'])->where('id', $event['id'])
                                    ->update(['previous_stock' => $event['previous_stock'] - $rejectedTotal]);
                            }
                            if ($event['new_stock'] !== null) {
                                DB::table($event['table'])->where('id', $event['id'])
                                    ->update(['new_stock' => $event['new_stock'] - $rejectedTotal - $event['rejected_quantity']]);
                            }
                            $lastStockQuantity = $event['accepted_quantity'];
                        }
                    }

                    $rejectedTotal += $event['rejected_quantity'];
                }

                DB::table('raw_materials')->where('id', $rawMaterial->id)->update([
                    'recent_stock' => $lastStockQuantity,
                    'total_stock' => (float) $rawMaterial->total_stock + ($includeRejected ? $rejectedTotal : -$rejectedTotal),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    private function stockEvents()
    {
        $receipts = DB::table('rfq_goods_receipt_items as items')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'items.goods_receipt_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'items.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('rfqs', 'rfqs.id', '=', 'requested_items.rfq_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
            ->where('items.received_quantity', '>', 0)
            ->get([
                'items.id', 'items.received_quantity', 'items.rejected_quantity', 'items.accepted_quantity',
                'items.previous_stock', 'items.new_stock', 'receipts.business_owner_id as owner_id',
                'rfqs.business_id', 'requested_items.material_catalog_id', 'materials.material_name',
                'quote_items.measurement_unit_id', 'receipts.received_at as occurred_at',
            ])
            ->map(fn ($event): array => $this->normalizeEvent($event, 'rfq_goods_receipt_items', 0));

        $replacements = DB::table('rfq_damage_replacement_delivery_items as items')
            ->join('rfq_damage_replacement_deliveries as deliveries', 'deliveries.id', '=', 'items.delivery_id')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'deliveries.goods_receipt_id')
            ->join('rfq_goods_receipt_items as receipt_items', 'receipt_items.id', '=', 'items.goods_receipt_item_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_items.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'requested_items.material_catalog_id')
            ->join('rfqs', 'rfqs.id', '=', 'requested_items.rfq_id')
            ->where('deliveries.status', 'received')
            ->where('items.received_quantity', '>', 0)
            ->get([
                'items.id', 'items.received_quantity', 'items.rejected_quantity', 'items.accepted_quantity',
                'items.previous_stock', 'items.new_stock', 'deliveries.business_owner_id as owner_id',
                'rfqs.business_id', 'requested_items.material_catalog_id', 'materials.material_name',
                'quote_items.measurement_unit_id', 'deliveries.received_at as occurred_at',
            ])
            ->map(fn ($event): array => $this->normalizeEvent($event, 'rfq_damage_replacement_delivery_items', 1));

        return $receipts->concat($replacements);
    }

    private function normalizeEvent(object $event, string $table, int $sourceOrder): array
    {
        return [
            'id' => (int) $event->id,
            'table' => $table,
            'source_order' => $sourceOrder,
            'owner_id' => (int) $event->owner_id,
            'business_id' => $event->business_id === null ? null : (int) $event->business_id,
            'material_catalog_id' => (int) $event->material_catalog_id,
            'material_name' => $event->material_name,
            'measurement_unit_id' => (int) $event->measurement_unit_id,
            'occurred_at' => (string) $event->occurred_at,
            'received_quantity' => (float) $event->received_quantity,
            'rejected_quantity' => (float) $event->rejected_quantity,
            'accepted_quantity' => (float) $event->accepted_quantity,
            'previous_stock' => $event->previous_stock === null ? null : (float) $event->previous_stock,
            'new_stock' => $event->new_stock === null ? null : (float) $event->new_stock,
        ];
    }
};
