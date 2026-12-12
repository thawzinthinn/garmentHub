<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class RfqPaymentRepository
{
    public function quotationForRfq(int $rfqId, int $quotationId, bool $lock = false): ?object
    {
        $query = DB::table('quotations as q')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'q.rfq_recipient_id')
            ->where('q.id', $quotationId)->where('recipients.rfq_id', $rfqId);

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first(['q.id', 'q.total_amount', 'q.payment_methods', 'recipients.supplier_profile_id']);
    }

    public function reservedPaymentAmount(int $quotationId): float
    {
        return (float) DB::table('rfq_payment_transactions')
            ->where('quotation_id', $quotationId)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('amount');
    }

    public function create(array $data): int
    {
        return DB::table('rfq_payment_transactions')->insertGetId($data);
    }

    public function review(int $id, int $supplierProfileId, string $status, ?string $response, int $userId): bool
    {
        return DB::table('rfq_payment_transactions')
            ->where('id', $id)->where('supplier_profile_id', $supplierProfileId)->where('status', 'pending')
            ->update([
                'status' => $status, 'supplier_response' => $response,
                'reviewed_by' => $userId, 'reviewed_at' => now(), 'updated_at' => now(),
            ]) > 0;
    }

    public function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');
        return $id === null ? null : (int) $id;
    }
}
