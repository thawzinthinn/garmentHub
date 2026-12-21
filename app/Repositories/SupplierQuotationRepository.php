<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class SupplierQuotationRepository
{
    public function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');
        return $id === null ? null : (int) $id;
    }

    public function recipient(int $id, int $rfqId, int $supplierId, bool $lock = false): ?object
    {
        $query = DB::table('rfq_recipients')->where('id', $id)->where('rfq_id', $rfqId)->where('supplier_profile_id', $supplierId);
        return ($lock ? $query->lockForUpdate() : $query)->first();
    }

    public function recipientForSupplier(int $recipientId, int $supplierId): ?object
    {
        return DB::table('rfq_recipients')->where('id', $recipientId)
            ->where('supplier_profile_id', $supplierId)->first();
    }

    public function hasQuotation(int $recipientId): bool
    {
        return DB::table('quotations')->where('rfq_recipient_id', $recipientId)->exists();
    }

    public function declineRecipient(int $recipientId, int $rejectedStatusId, string $reason): void
    {
        DB::table('rfq_recipients')->where('id', $recipientId)->update([
            'response_status_id' => $rejectedStatusId,
            'response_notes' => $reason,
            'responded_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function rfqItem(int $itemId, int $rfqId): ?object
    {
        return DB::table('rfq_items')->where('id', $itemId)->where('rfq_id', $rfqId)->first();
    }

    public function canQuoteMaterial(int $supplierId, int $catalogId): bool
    {
        return DB::table('supplier_material_listings')->where('supplier_profile_id', $supplierId)->where('material_catalog_id', $catalogId)->exists();
    }

    public function listingUnitPrice(int $supplierId, int $catalogId): ?float
    {
        $price = DB::table('supplier_material_listings')
            ->where('supplier_profile_id', $supplierId)
            ->where('material_catalog_id', $catalogId)
            ->value('unit_price');

        return $price === null ? null : (float) $price;
    }

    public function listingStock(int $supplierId, int $catalogId, bool $lock = false): ?float
    {
        $query = DB::table('supplier_material_listings')
            ->where('supplier_profile_id', $supplierId)
            ->where('material_catalog_id', $catalogId);

        if ($lock) {
            $query->lockForUpdate();
        }

        $stock = $query->value('minimum_order_quantity');

        return $stock === null ? null : (float) $stock;
    }

    public function statusId(string $key): int
    {
        $id = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'status')->where('items.key', $key)->value('items.id');
        abort_unless($id, 500, "The '{$key}' status is not configured.");
        return (int) $id;
    }

    public function quotation(int $recipientId, bool $lock = false): ?object
    {
        $query = DB::table('quotations')->where('rfq_recipient_id', $recipientId);
        return ($lock ? $query->lockForUpdate() : $query)->first();
    }

    public function saveQuotation(?int $quotationId, array $data, int $recipientId): int
    {
        $now = now();
        $values = [
            'quotation_status_id' => $data['quotation_status_id'], 'valid_until' => $data['valid_until'],
            'notes' => $data['notes'] ?? null, 'delivery_days' => $data['delivery_days'],
            'payment_terms' => $data['payment_terms'], 'advance_percentage' => $data['advance_percentage'] ?? null,
            'payment_note' => $data['payment_note'] ?? null,
            'payment_methods' => json_encode(array_values($data['payment_methods'])),
            'payment_details' => json_encode($data['payment_details'] ?? (object) []),
            'submitted_at' => $now, 'updated_at' => $now,
        ];
        if ($quotationId) {
            DB::table('quotations')->where('id', $quotationId)->update($values);
            return $quotationId;
        }
        return DB::table('quotations')->insertGetId($values + [
            'rfq_recipient_id' => $recipientId,
            'quotation_number' => $data['quotation_number'],
            'created_at' => $now,
        ]);
    }

    public function saveItem(int $quotationId, array $data): array
    {
        $now = now();
        $lineTotal = round((float) $data['unit_price'] * (float) $data['offered_quantity'], 2);

        DB::table('quotation_items')->updateOrInsert(
            ['quotation_id' => $quotationId, 'rfq_item_id' => $data['rfq_item_id']],
            ['unit_price' => $data['unit_price'], 'offered_quantity' => $data['offered_quantity'],
                'total_amount' => $lineTotal,
                'measurement_unit_id' => $data['measurement_unit_id'], 'notes' => $data['notes'] ?? null,
                'updated_at' => $now, 'created_at' => $now]
        );

        $quotationTotal = (float) DB::table('quotation_items')
            ->where('quotation_id', $quotationId)
            ->sum('total_amount');

        DB::table('quotations')->where('id', $quotationId)->update([
            'total_amount' => round($quotationTotal, 2),
            'updated_at' => $now,
        ]);

        return [
            'line_total' => $lineTotal,
            'total_amount' => round($quotationTotal, 2),
        ];
    }

    public function markResponded(int $recipientId): void
    {
        DB::table('rfq_recipients')->where('id', $recipientId)->update(['responded_at' => now(), 'response_notes' => null, 'updated_at' => now()]);
    }

    public function quotationNumber(int $quotationId): ?string
    {
        return DB::table('quotations')->where('id', $quotationId)->value('quotation_number');
    }
}
