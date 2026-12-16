<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class SupplierStatusRepository
{
    public function statusId(string $key): ?int
    {
        $id = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'business-status')
            ->where('items.key', $key)
            ->value('items.id');

        return $id === null ? null : (int) $id;
    }

    public function update(int $supplierId, int $statusId): bool
    {
        return DB::table('supplier_profiles')
            ->where('id', $supplierId)
            ->update(['supplier_status_id' => $statusId, 'updated_at' => now()]) > 0;
    }
}
