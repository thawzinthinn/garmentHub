<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class SupplierPaymentProfileRepository
{
    public function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');
        return $id === null ? null : (int) $id;
    }

    public function save(int $supplierProfileId, array $methods, array $details): void
    {
        $now = now();
        DB::table('supplier_payment_profiles')->updateOrInsert(
            ['supplier_profile_id' => $supplierProfileId],
            [
                'methods' => json_encode(array_values(array_unique($methods))),
                'details' => json_encode($details),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }
}
