<?php

namespace App\Repositories;

use App\Models\SupplierProfile;
use App\Models\SupplierMaterialListing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SupplierMaterialRequestRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('RfqRecipient');
    }

    public function supplierRfqData(int $userId): array
    {
        $supplierProfileId = DB::table('supplier_profiles')
            ->where('user_id', $userId)
            ->value('id');

        if (!$supplierProfileId) {
            return ['incoming' => [], 'history' => [], 'payments' => []];
        }

        $rows = DB::table('rfqs as rfqs')
            ->join(
                'rfq_recipients as recipients',
                'recipients.rfq_id',
                '=',
                'rfqs.id'
            )
            ->join(
                'supplier_profiles as suppliers',
                'suppliers.id',
                '=',
                'recipients.supplier_profile_id'
            )
            ->leftJoin(
                'businesses as businesses',
                'businesses.id',
                '=',
                'rfqs.business_id'
            )
            ->leftJoin('users as business_owners', 'business_owners.id', '=', 'rfqs.created_by')
            ->leftJoin(
                'rfq_items as items',
                'items.rfq_id',
                '=',
                'rfqs.id'
            )
            ->leftJoin(
                'material_catalog as materials',
                'materials.id',
                '=',
                'items.material_catalog_id'
            )
            ->leftJoin(
                'measurement_units as units',
                'units.id',
                '=',
                'items.measurement_unit_id'
            )
            ->leftJoin(
                'master_data_items as response_statuses',
                'response_statuses.id',
                '=',
                'recipients.response_status_id'
            )
            ->leftJoin(
                'quotations as quotations',
                'quotations.rfq_recipient_id',
                '=',
                'recipients.id'
            )
            ->leftJoin(
                'master_data_items as quotation_statuses',
                'quotation_statuses.id',
                '=',
                'quotations.quotation_status_id'
            )
            ->leftJoinSub(
                DB::table('rfq_payment_transactions')
                    ->select('quotation_id')
                    ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount")
                    ->selectRaw("SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending_amount")
                    ->groupBy('quotation_id'),
                'payment_totals',
                'payment_totals.quotation_id',
                '=',
                'quotations.id'
            )
            ->leftJoin('quotation_items as quote_items', function ($join): void {
                $join->on('quote_items.quotation_id', '=', 'quotations.id')
                    ->on('quote_items.rfq_item_id', '=', 'items.id');
            })
            ->leftJoin('supplier_material_listings as supplier_listings', function ($join): void {
                $join->on('supplier_listings.supplier_profile_id', '=', 'recipients.supplier_profile_id')
                    ->on('supplier_listings.material_catalog_id', '=', 'items.material_catalog_id');
            })
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->orderByDesc('recipients.sent_at')
            ->get([
                'rfqs.id',
                'recipients.id as rfq_recipient_id',
                'recipients.response_notes',
                'response_statuses.key as response_status_key',
                'rfqs.rfq_number',
                'rfqs.request_date',
                'rfqs.quotation_deadline',
                'rfqs.required_date',
                'rfqs.total_amount as rfq_total_amount',
                'rfqs.delivery_address',
                'rfqs.payment_preference',
                'rfqs.notes',
                'recipients.responded_at',
                'items.id as rfq_item_id',
                'items.material_catalog_id',
                'businesses.business_name',
                'business_owners.first_name as owner_first_name',
                'business_owners.middle_name as owner_middle_name',
                'business_owners.last_name as owner_last_name',
                'suppliers.supplier_name',
                'materials.material_name',
                'materials.description',
                'items.requested_quantity',
                'items.unit_price as rfq_item_unit_price',
                'supplier_listings.unit_price as current_listing_unit_price',
                'supplier_listings.minimum_order_quantity as supplier_stock_quantity',
                'items.specifications',
                'units.id as measurement_unit_id',
                'units.unit_name',
                'units.unit_symbol',
                'quotations.id as quotation_id',
                'quotations.quotation_number',
                'quotations.total_amount as quotation_total_amount',
                'quotations.valid_until',
                'quotations.submitted_at',
                'quotations.delivery_days',
                'quotations.payment_terms',
                'quotations.advance_percentage',
                'quotations.payment_note',
                'quotations.payment_methods',
                'quotations.payment_details',
                'quotations.notes as quotation_notes',
                'quotation_statuses.key as quotation_status_key',
                'payment_totals.paid_amount as payment_paid_amount',
                'payment_totals.pending_amount as payment_pending_amount',
                'quote_items.unit_price',
                'quote_items.offered_quantity',
                'quote_items.total_amount as line_total',
            ]);

        $colorsByMaterial = SupplierMaterialListing::query()
            ->with('colors:id,color_name,color_code')
            ->where('supplier_profile_id', $supplierProfileId)
            ->whereIn('material_catalog_id', $rows->pluck('material_catalog_id')->filter()->unique())
            ->get(['id', 'material_catalog_id'])
            ->keyBy('material_catalog_id')
            ->map(fn (SupplierMaterialListing $listing): array => $listing->colors
                ->map(fn ($color): array => [
                    'id' => (int) $color->id,
                    'name' => $color->color_name,
                    'code' => $color->color_code,
                ])->values()->all());

        $incoming = $rows->map(function (object $rfq) use ($colorsByMaterial): array {
            $quotationTotal = (float) ($rfq->quotation_total_amount ?? 0);
            $paidAmount = (float) ($rfq->payment_paid_amount ?? 0);
            $pendingAmount = (float) ($rfq->payment_pending_amount ?? 0);
            $remainingAmount = max(0, $quotationTotal - $paidAmount);
            $paymentStatus = $quotationTotal > 0 && $remainingAmount <= 0.009
                ? 'Paid'
                : ($paidAmount > 0
                    ? 'Partially Paid'
                    : ($pendingAmount > 0 ? 'Payment Under Review' : 'Unpaid'));

            $status = match ($paymentStatus) {
                'Paid', 'Partially Paid', 'Payment Under Review' => $paymentStatus,
                default => $rfq->unit_price !== null
                    ? match ($rfq->quotation_status_key) {
                        'pending' => 'Quotation Submitted',
                        'approved' => 'Accepted',
                        'rejected' => 'Declined',
                        default => 'New',
                    }
                    : ($rfq->response_status_key === 'rejected' ? 'Rejected by Supplier' : 'New'),
            };

            return [
                'id' => $rfq->id,
                'rfq_id' => $rfq->id,
                'rfq_recipient_id' => $rfq->rfq_recipient_id,
                'quotation_id' => $rfq->quotation_id,
                'rfq_item_id' => $rfq->rfq_item_id,
                'measurement_unit_id' => $rfq->measurement_unit_id,
                'ref' => $rfq->rfq_number,
                'business' => $this->buyerDisplayName($rfq),
                'date' => $rfq->request_date
                    ? substr((string) $rfq->request_date, 0, 10)
                    : null,
                'deadline' => $rfq->quotation_deadline,
                'item' => $rfq->material_name ?: 'Material request',
                'colors' => $colorsByMaterial->get($rfq->material_catalog_id, []),
                'category' => 'Materials',
                'quantity' => (float) ($rfq->requested_quantity ?? 0),
                'available_quantity' => $rfq->supplier_stock_quantity === null
                    ? null
                    : (float) $rfq->supplier_stock_quantity,
                'rfq_total_amount' => $rfq->rfq_total_amount === null
                    ? null
                    : (float) $rfq->rfq_total_amount,
                'quotation_total_amount' => $rfq->quotation_total_amount === null
                    ? null
                    : $quotationTotal,
                'paid_amount' => $paidAmount,
                'pending_amount' => $pendingAmount,
                'remaining_amount' => $quotationTotal > 0 ? $remainingAmount : null,
                'payment_status' => $paymentStatus,
                'quotation_status' => match ($rfq->quotation_status_key) {
                    'pending' => 'Quotation Submitted',
                    'approved' => 'Accepted',
                    'rejected' => 'Declined',
                    default => 'New',
                },
                'unit_price' => $rfq->rfq_item_unit_price !== null
                    ? (float) $rfq->rfq_item_unit_price
                    : ($rfq->current_listing_unit_price === null
                        ? null
                        : (float) $rfq->current_listing_unit_price),
                'unit' => $rfq->unit_symbol ?: $rfq->unit_name ?: '',
                'description' => $rfq->description ?? '',
                'specifications' => $rfq->specifications ?? '',
                'delivery_date' => $rfq->required_date,
                'delivery_address' => $rfq->delivery_address ?? '',
                'payment_preference' => $this->paymentPreferenceLabel(
                    $rfq->payment_preference
                ),
                'notes' => $rfq->notes ?? '',
                'status' => $status,
            ];
        });

        $history = $rows
            ->filter(fn(object $rfq): bool => $rfq->unit_price !== null
                || $rfq->response_status_key === 'rejected')
            ->map(function (object $rfq) use ($colorsByMaterial): array {
                $quotationTotal = (float) ($rfq->quotation_total_amount ?? 0);
                $paidAmount = (float) ($rfq->payment_paid_amount ?? 0);
                $pendingAmount = (float) ($rfq->payment_pending_amount ?? 0);
                $remainingAmount = max(0, $quotationTotal - $paidAmount);
                $paymentStatus = $quotationTotal > 0 && $remainingAmount <= 0.009
                    ? 'Paid'
                    : ($paidAmount > 0
                        ? 'Partially Paid'
                        : ($pendingAmount > 0 ? 'Payment Under Review' : null));
                $status = $paymentStatus ?? match ($rfq->quotation_status_key) {
                    'pending' => 'Submitted', 'approved' => 'Accepted',
                    'rejected' => 'Declined', default => 'Rejected by Supplier',
                };

                return [
                    'id' => $rfq->quotation_id ?? $rfq->rfq_recipient_id,
                    'rfq_ref' => $rfq->rfq_number,
                    'business' => $this->buyerDisplayName($rfq),
                    'item' => $rfq->material_name ?: 'Material request',
                    'colors' => $colorsByMaterial->get($rfq->material_catalog_id, []),
                    'quantity' => (float) ($rfq->offered_quantity ?? $rfq->requested_quantity ?? 0),
                    'unit' => $rfq->unit_symbol ?: $rfq->unit_name ?: '',
                    'unit_price' => (float) ($rfq->unit_price ?? 0),
                    'total' => $rfq->line_total !== null
                        ? (float) $rfq->line_total
                        : (float) ($rfq->unit_price ?? 0) * (float) ($rfq->offered_quantity ?? 0),
                    'quotation_total' => $rfq->quotation_total_amount === null
                        ? null
                        : (float) $rfq->quotation_total_amount,
                    'paid_amount' => $paidAmount,
                    'pending_amount' => $pendingAmount,
                    'remaining_amount' => $remainingAmount,
                    'payment_status' => $paymentStatus ?? 'Unpaid',
                    'delivery_days' => (int) ($rfq->delivery_days ?? 0),
                    'valid_until' => $rfq->valid_until,
                    'payment_terms' => $rfq->payment_terms ?? 'Not applicable',
                    'advance_percentage' => (int) ($rfq->advance_percentage ?? 0),
                    'payment_note' => $rfq->payment_note ?? '',
                    'payment_methods' => json_decode($rfq->payment_methods ?? '[]', true) ?: [],
                    'payment_details' => json_decode($rfq->payment_details ?? '{}', true) ?: [],
                    'notes' => $rfq->quotation_notes
                        ?? $rfq->response_notes
                        ?? '',
                    'submitted_at' => $rfq->submitted_at
                        ? substr((string) $rfq->submitted_at, 0, 10)
                        : ($rfq->responded_at
                            ? substr((string) $rfq->responded_at, 0, 10)
                            : null),
                    'status' => $status,
                    'buyer_note' => '',
                ];
            })
            ->values()
            ->all();

        $payments = DB::table('rfq_payment_transactions as payments')
            ->join('rfqs', 'rfqs.id', '=', 'payments.rfq_id')
            ->leftJoin('quotations', 'quotations.id', '=', 'payments.quotation_id')
            ->leftJoinSub(
                DB::table('rfq_payment_transactions')
                    ->select('quotation_id')
                    ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount")
                    ->selectRaw("SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending_amount")
                    ->groupBy('quotation_id'),
                'payment_totals',
                'payment_totals.quotation_id',
                '=',
                'payments.quotation_id'
            )
            ->where('payments.supplier_profile_id', $supplierProfileId)
            ->orderByDesc('payments.created_at')
            ->select([
                'payments.id', 'payments.quotation_id', 'payments.amount', 'payments.payment_method',
                'payments.transaction_reference', 'payments.paid_at', 'payments.screenshot_path',
                'payments.status', 'payments.supplier_response', 'rfqs.rfq_number',
                'quotations.total_amount as quotation_total',
                'payment_totals.paid_amount', 'payment_totals.pending_amount',
            ])
            ->selectSub(DB::table('rfq_items as items')
                ->join('material_catalog as materials', 'materials.id', '=', 'items.material_catalog_id')
                ->select('materials.material_name')
                ->whereColumn('items.rfq_id', 'rfqs.id')
                ->limit(1), 'material_name')
            ->get()
            ->map(function ($payment): array {
                $paidAmount = (float) ($payment->paid_amount ?? 0);
                $pendingAmount = (float) ($payment->pending_amount ?? 0);
                $total = (float) ($payment->quotation_total ?? 0);
                $remaining = max(0, $total - $paidAmount);
                $overallStatus = $total > 0 && $remaining <= 0.009
                    ? 'Paid'
                    : ($paidAmount > 0 ? 'Partially Paid' : ($pendingAmount > 0 ? 'Payment Under Review' : 'Unpaid'));

                return [
                'id' => $payment->id, 'quotation_id' => $payment->quotation_id,
                'amount' => (float) $payment->amount,
                'quotation_total' => $total, 'paid_amount' => $paidAmount,
                'pending_amount' => $pendingAmount,
                'remaining_amount' => $remaining, 'payment_status' => $overallStatus,
                'method' => $payment->payment_method, 'reference' => $payment->transaction_reference,
                'paid_at' => $payment->paid_at, 'rfq' => $payment->rfq_number,
                'item' => $payment->material_name, 'status' => $payment->status,
                'response' => $payment->supplier_response,
                'screenshot_url' => \Illuminate\Support\Facades\Storage::disk('public')->url($payment->screenshot_path),
                ];
            })->values()->all();

        return [
            'incoming' => $incoming->values()->all(),
            'history' => $history,
            'payments' => $payments,
        ];
    }

    private function paymentPreferenceLabel(?string $preference): string
    {
        return match ($preference) {
            'payment_on_delivery' => 'Payment on Delivery',
            'full_advance' => 'Full Advance',
            'partial_advance' => '50% Advance, 50% on Delivery',
            'credit' => 'Credit',
            'custom' => 'Custom',
            default => $preference ?? '',
        };
    }
    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        $supplierProfileId = SupplierProfile::query()
            ->where('user_id', Auth::id())
            ->value('id');

        return $supplierProfileId
            ? $this->query()->where('supplier_profile_id', $supplierProfileId)->get()
            : collect();
    }

    private function buyerDisplayName(object $rfq): string
    {
        $businessName = trim((string) ($rfq->business_name ?? ''));

        if ($businessName !== '') {
            return $businessName;
        }

        $ownerName = trim(implode(' ', array_filter([
            $rfq->owner_first_name ?? null,
            $rfq->owner_middle_name ?? null,
            $rfq->owner_last_name ?? null,
        ])));

        return $ownerName !== '' ? $ownerName : 'Business owner';
    }
}
