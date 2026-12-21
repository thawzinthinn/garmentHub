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
        return DB::transaction(function () use ($id, $supplierProfileId, $status, $response, $userId): bool {
            $payment = DB::table('rfq_payment_transactions')
                ->where('id', $id)->where('supplier_profile_id', $supplierProfileId)->where('status', 'pending')
                ->lockForUpdate()->first(['id', 'quotation_id', 'amount']);

            if (! $payment) {
                return false;
            }

            $quotation = DB::table('quotations')->where('id', $payment->quotation_id)
                ->lockForUpdate()->first(['id', 'total_amount']);
            $previouslyAcceptedAmount = (float) DB::table('rfq_payment_transactions')
                ->where('quotation_id', $payment->quotation_id)
                ->where('status', 'paid')
                ->sum('amount');

            DB::table('rfq_payment_transactions')->where('id', $id)->update([
                'status' => $status, 'supplier_response' => $response,
                'reviewed_by' => $userId, 'reviewed_at' => now(), 'updated_at' => now(),
            ]);

            if ($status === 'paid' && $quotation && $previouslyAcceptedAmount <= 0.009) {
                $quantities = DB::table('quotation_items as quote_items')
                    ->join('rfq_items as requested_items', 'requested_items.id', '=', 'quote_items.rfq_item_id')
                    ->where('quote_items.quotation_id', $quotation->id)
                    ->groupBy('requested_items.material_catalog_id')
                    ->get([
                        'requested_items.material_catalog_id',
                        DB::raw('SUM(quote_items.offered_quantity) as purchased_quantity'),
                    ]);

                foreach ($quantities as $item) {
                    $listing = DB::table('supplier_material_listings')
                        ->where('supplier_profile_id', $supplierProfileId)
                        ->where('material_catalog_id', $item->material_catalog_id)
                        ->whereNotNull('minimum_order_quantity')
                        ->lockForUpdate()->first(['id', 'minimum_order_quantity']);

                    if ($listing) {
                        DB::table('supplier_material_listings')->where('id', $listing->id)->update([
                            'minimum_order_quantity' => max(0, (float) $listing->minimum_order_quantity - (float) $item->purchased_quantity),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            return true;
        });
    }

    public function supplierProfileId(int $userId): ?int
    {
        $id = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');
        return $id === null ? null : (int) $id;
    }
}
