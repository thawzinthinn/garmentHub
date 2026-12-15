<?php

namespace App\Repositories;

use App\Contracts\RawMaterialInterface;
use Illuminate\Pagination\LengthAwarePaginator;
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

        $latestRequests = DB::table('low_stock_material_requests')
            ->where('employee_id', $employeeId)
            ->orderByDesc('id')
            ->get(['raw_material_id', 'status'])
            ->unique('raw_material_id')
            ->keyBy('raw_material_id');

        return $materials->map(function ($material) use ($latestReceiptLines, $latestRequests): array {
            $lastReceipt = $latestReceiptLines->get($material->business_owner_id . ':' . $material->material_catalog_id);
            $latestRequest = $latestRequests->get((int) $material->getKey());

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
                'is_low_stock' => (float) ($material->total_stock ?? 0) < 50,
                'request_status' => $latestRequest?->status,
            ];
        })->all();
    }

    public function stockHistoryForEmployee(int $employeeId, ?int $materialId = null, array $filters = []): array
    {
        $materials = $this->model->newQuery()
            ->where(function ($query) use ($employeeId): void {
                $query->whereIn('business_owner_id', $this->approvedOwnerIds($employeeId))
                    ->orWhere('business_owner_id', $employeeId);
            })
            ->with('measurementUnit:id,unit_symbol,unit_name')
            ->orderBy('material_name')
            ->get();

        $materialOptions = $materials->map(fn ($item): array => [
            'id' => (int) $item->getKey(),
            'name' => $item->material_name,
            'code' => $item->material_code,
            'unit' => $item->measurementUnit?->unit_symbol ?: $item->measurementUnit?->unit_name ?: '',
        ])->all();

        if ($materialId !== null) {
            abort_unless($materials->contains(fn ($item): bool => (int) $item->getKey() === $materialId), 404);
            $historyMaterials = $materials->where(fn ($item): bool => (int) $item->getKey() === $materialId)->values();
        } else {
            $historyMaterials = $materials;
        }

        $stockByOwnerAndCatalog = $historyMaterials->keyBy(
            fn ($item): string => $item->business_owner_id . ':' . $item->material_catalog_id
        );

        $query = DB::table('rfq_goods_receipt_items as receipt_lines')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'receipt_lines.goods_receipt_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_lines.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as catalog', 'catalog.id', '=', 'requested_items.material_catalog_id')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('supplier_profiles', 'supplier_profiles.id', '=', 'recipients.supplier_profile_id')
            ->where('receipt_lines.accepted_quantity', '>', 0)
            ->when($historyMaterials->isEmpty(), fn ($query) => $query->whereRaw('1 = 0'))
            ->when($historyMaterials->isNotEmpty(), function ($query) use ($historyMaterials): void {
                $query->where(function ($ownerCatalogs) use ($historyMaterials): void {
                    foreach ($historyMaterials as $material) {
                        $ownerCatalogs->orWhere(function ($pair) use ($material): void {
                            $pair->where('receipts.business_owner_id', $material->business_owner_id)
                                ->where('requested_items.material_catalog_id', $material->material_catalog_id);
                        });
                    }
                });
            })
            ->select([
                'receipts.business_owner_id',
                'requested_items.material_catalog_id',
                'receipts.received_at',
                'rfqs.rfq_number',
                'quotations.quotation_number',
                'supplier_profiles.supplier_name',
                'receipt_lines.order_quantity',
                'receipt_lines.received_quantity',
                'receipt_lines.rejected_quantity',
                'receipt_lines.accepted_quantity',
                'receipt_lines.previous_stock',
                'receipt_lines.new_stock',
            ]);

        if (! empty($filters['from'])) {
            $query->whereDate('receipts.received_at', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $query->whereDate('receipts.received_at', '<=', $filters['to']);
        }
        if (! empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $query->where(function ($search) use ($term): void {
                $search->where('catalog.material_name', 'like', $term)
                    ->orWhere('rfqs.rfq_number', 'like', $term)
                    ->orWhere('quotations.quotation_number', 'like', $term)
                    ->orWhere('supplier_profiles.supplier_name', 'like', $term);
            });
        }

        $receiptLines = $query
            ->orderByDesc('receipts.received_at')
            ->orderByDesc('receipt_lines.id')
            ->get();

        $receiptMovements = $receiptLines->map(function ($line) use ($stockByOwnerAndCatalog): array {
            $material = $stockByOwnerAndCatalog->get(
                $line->business_owner_id . ':' . $line->material_catalog_id
            );

            return [
                'material_id' => (int) $material->getKey(),
                'material' => $material->material_name,
                'unit' => $material->measurementUnit?->unit_symbol ?: $material->measurementUnit?->unit_name ?: '',
                'received_at' => $line->received_at,
                'reference' => $line->rfq_number ?: $line->quotation_number,
                'movement_type' => 'Goods receipt',
                'supplier' => $line->supplier_name ?: 'Supplier',
                'order_quantity' => (float) $line->order_quantity,
                'received_quantity' => (float) $line->received_quantity,
                'rejected_quantity' => (float) $line->rejected_quantity,
                'accepted_quantity' => (float) $line->accepted_quantity,
                'previous_stock' => $line->previous_stock === null ? null : (float) $line->previous_stock,
                'new_stock' => $line->new_stock === null ? null : (float) $line->new_stock,
            ];
        });

        $replacementQuery = DB::table('rfq_damage_replacement_delivery_items as replacement_items')
            ->join('rfq_damage_replacement_deliveries as deliveries', 'deliveries.id', '=', 'replacement_items.delivery_id')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'deliveries.goods_receipt_id')
            ->join('rfq_goods_receipt_items as receipt_lines', 'receipt_lines.id', '=', 'replacement_items.goods_receipt_item_id')
            ->join('quotation_items as quote_items', 'quote_items.id', '=', 'receipt_lines.quotation_item_id')
            ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
            ->join('material_catalog as catalog', 'catalog.id', '=', 'requested_items.material_catalog_id')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('supplier_profiles', 'supplier_profiles.id', '=', 'deliveries.supplier_profile_id')
            ->where('deliveries.status', 'received')
            ->where('replacement_items.accepted_quantity', '>', 0)
            ->when($historyMaterials->isEmpty(), fn ($replacementQuery) => $replacementQuery->whereRaw('1 = 0'))
            ->when($historyMaterials->isNotEmpty(), function ($replacementQuery) use ($historyMaterials): void {
                $replacementQuery->where(function ($ownerCatalogs) use ($historyMaterials): void {
                    foreach ($historyMaterials as $material) {
                        $ownerCatalogs->orWhere(function ($pair) use ($material): void {
                            $pair->where('deliveries.business_owner_id', $material->business_owner_id)
                                ->where('requested_items.material_catalog_id', $material->material_catalog_id);
                        });
                    }
                });
            })
            ->select([
                'deliveries.id as delivery_id', 'deliveries.business_owner_id', 'deliveries.reference',
                'deliveries.received_at', 'requested_items.material_catalog_id', 'rfqs.rfq_number',
                'quotations.quotation_number', 'supplier_profiles.supplier_name',
                'replacement_items.sent_quantity', 'replacement_items.received_quantity',
                'replacement_items.rejected_quantity', 'replacement_items.accepted_quantity',
                'replacement_items.previous_stock', 'replacement_items.new_stock',
            ]);

        if (! empty($filters['from'])) {
            $replacementQuery->whereDate('deliveries.received_at', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $replacementQuery->whereDate('deliveries.received_at', '<=', $filters['to']);
        }
        if (! empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $replacementQuery->where(function ($search) use ($term): void {
                $search->where('catalog.material_name', 'like', $term)
                    ->orWhere('deliveries.reference', 'like', $term)
                    ->orWhere('rfqs.rfq_number', 'like', $term)
                    ->orWhere('quotations.quotation_number', 'like', $term)
                    ->orWhere('supplier_profiles.supplier_name', 'like', $term);
            });
        }

        $replacementMovements = $replacementQuery->get()->map(function ($line) use ($stockByOwnerAndCatalog): array {
            $material = $stockByOwnerAndCatalog->get($line->business_owner_id . ':' . $line->material_catalog_id);

            return [
                'material_id' => (int) $material->getKey(),
                'material' => $material->material_name,
                'unit' => $material->measurementUnit?->unit_symbol ?: $material->measurementUnit?->unit_name ?: '',
                'received_at' => $line->received_at,
                'reference' => $line->reference ?: ($line->rfq_number ?: $line->quotation_number),
                'movement_type' => 'Replacement delivery',
                'supplier' => $line->supplier_name ?: 'Supplier',
                'order_quantity' => (float) $line->sent_quantity,
                'received_quantity' => (float) $line->received_quantity,
                'rejected_quantity' => (float) $line->rejected_quantity,
                'accepted_quantity' => (float) $line->accepted_quantity,
                'previous_stock' => $line->previous_stock === null ? null : (float) $line->previous_stock,
                'new_stock' => $line->new_stock === null ? null : (float) $line->new_stock,
            ];
        });

        $allMovements = $receiptMovements->concat($replacementMovements)
            ->sortByDesc('received_at')->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $history = new LengthAwarePaginator(
            $allMovements->forPage($page, 20)->values(),
            $allMovements->count(),
            20,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return [
            'materials' => $materialOptions,
            'history' => $history,
            'filters' => [
                'material' => $materialId ?? '',
                'from' => $filters['from'] ?? '',
                'to' => $filters['to'] ?? '',
                'search' => $filters['search'] ?? '',
            ],
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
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
