<?php

namespace App\Repositories;

use App\Contracts\RawMaterialInterface;
use Illuminate\Support\Facades\DB;

class RawMaterialRepository extends BaseRepository implements RawMaterialInterface
{
    public function __construct()
    {
        parent::__construct('RawMaterial');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->model->newQuery()
            ->where(function ($query): void {
                $userId = (int) auth()->id();
                $query->whereIn('business_owner_id', $this->approvedOwnerIds($userId))
                    ->orWhere('business_owner_id', $userId);
            })
            ->orderBy('material_name')
            ->paginate(20);
    }

    public function stockBalancesForEmployee(int $employeeId): array
    {
        $materials = $this->model->newQuery()
            ->where(function ($query) use ($employeeId): void {
                $query->whereIn('business_owner_id', $this->approvedOwnerIds($employeeId))
                    ->orWhere('business_owner_id', $employeeId);
            })
            ->with('measurementUnit:id,unit_symbol,unit_name')
            ->orderBy('material_name')
            ->get();

        if ($materials->isEmpty()) {
            return [];
        }

        $catalogIds = $materials->pluck('material_catalog_id')->unique()->values();
        $ownerIds = $materials->pluck('business_owner_id')->unique()->values();

        $latestReceiptLines = DB::table('rfq_goods_receipt_items as receipt_lines')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'receipt_lines.goods_receipt_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_lines.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->whereIn('receipts.business_owner_id', $ownerIds)
            ->whereIn('requested_items.material_catalog_id', $catalogIds)
            ->orderByDesc('receipts.received_at')->orderByDesc('receipt_lines.id')
            ->get([
                'receipts.business_owner_id', 'requested_items.material_catalog_id',
                'receipt_lines.previous_stock', 'receipt_lines.new_stock', 'receipt_lines.accepted_quantity',
                'receipts.received_at',
            ])
            ->unique(fn ($line): string => $line->business_owner_id . ':' . $line->material_catalog_id)
            ->keyBy(fn ($line): string => $line->business_owner_id . ':' . $line->material_catalog_id);

        return $materials->map(function ($material) use ($latestReceiptLines): array {
            $lastReceipt = $latestReceiptLines->get($material->business_owner_id . ':' . $material->material_catalog_id);

            return [
                'id' => (int) $material->getKey(),
                'name' => $material->material_name,
                'code' => $material->material_code,
                'unit' => $material->measurementUnit?->unit_symbol ?: $material->measurementUnit?->unit_name ?: '',
                'recent_stock' => (float) ($lastReceipt?->accepted_quantity ?? $material->recent_stock ?? 0),
                'new_stock' => (float) ($lastReceipt?->new_stock ?? $material->total_stock ?? 0),
                'total_stock' => (float) ($material->total_stock ?? 0),
                'previous_stock' => (float) ($lastReceipt?->previous_stock ?? 0),
                'last_received_at' => $lastReceipt?->received_at,
                'reorder_level' => (float) ($material->reorder_level ?? 0),
                'is_low_stock' => (float) ($material->total_stock ?? 0) <= (float) ($material->reorder_level ?? 0),
            ];
        })->all();
    }

    private function approvedOwnerIds(int $employeeId)
    {
        return DB::table('business_access_requests as access_requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('access_requests.user_id', $employeeId)
            ->where('categories.key', 'status')
            ->where('statuses.key', 'approved')
            ->whereNotNull('access_requests.business_owner_id')
            ->select('access_requests.business_owner_id');
    }
}
