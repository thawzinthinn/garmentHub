<?php

namespace App\Repositories;

use App\Contracts\PurchaseOrderInterface;
use App\Models\Business;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseOrderRepository extends BaseRepository implements PurchaseOrderInterface
{
    public function __construct()
    {
        parent::__construct('PurchaseOrder');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()
            ->whereIn('business_id', Business::query()
                ->where('owner_user_id', request()->user()->getKey())
                ->select('id'))
            ->orderByDesc('order_date')
            ->paginate(15);
    }

    public function businessOwnerPurchaseOrderData(Request $request, int $ownerUserId): array
    {
        $baseQuery = $this->businessOwnerPurchaseOrderQuery($ownerUserId);

        $statusOptions = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'order-status')
            ->where('statuses.is_active', true)
            ->orderBy('statuses.sort_order')
            ->get(['statuses.key', 'statuses.value']);

        $statusFilter = $request->query('status', 'all');
        if (!is_string($statusFilter)) {
            $statusFilter = 'all';
        } elseif ($statusFilter !== 'all' && !$statusOptions->contains('key', $statusFilter)) {
            $statusFilter = 'all';
        }

        $search = $request->query('search', '');
        $search = is_string($search) ? Str::substr(trim($search), 0, 100) : '';

        $filteredQuery = clone $baseQuery;
        if ($statusFilter !== 'all') {
            $filteredQuery->where('statuses.key', $statusFilter);
        }
        if ($search !== '') {
            $filteredQuery->where(function (Builder $query) use ($search): void {
                $like = "%{$search}%";
                $query->where('purchase_orders.po_number', 'like', $like)
                    ->orWhere('businesses.business_name', 'like', $like)
                    ->orWhere('suppliers.supplier_name', 'like', $like);
            });
        }

        $orders = $filteredQuery
            ->orderByDesc('purchase_orders.order_date')
            ->orderByDesc('purchase_orders.id')
            ->paginate(15)
            ->withQueryString();

        $orderIds = collect($orders->items())->pluck('id');
        $itemsByOrder = collect();
        $paymentsByOrder = collect();
        $rfqPaymentsByOrder = collect();

        if ($orderIds->isNotEmpty()) {
            $itemsByOrder = DB::table('purchase_order_items as lines')
                ->join('purchase_orders as purchase_orders', 'purchase_orders.id', '=', 'lines.purchase_order_id')
                ->join('businesses as businesses', 'businesses.id', '=', 'purchase_orders.business_id')
                ->join('raw_materials as materials', 'materials.id', '=', 'lines.raw_material_id')
                ->join('measurement_units as units', 'units.id', '=', 'lines.measurement_unit_id')
                ->where('businesses.owner_user_id', $ownerUserId)
                ->whereIn('lines.purchase_order_id', $orderIds)
                ->get([
                    'lines.purchase_order_id', 'materials.material_name',
                    'lines.ordered_quantity', 'units.unit_symbol',
                    'lines.unit_price', 'lines.line_total',
                ])
                ->groupBy('purchase_order_id');

            $paymentsByOrder = DB::table('supplier_payment_requests as requests')
                ->join('purchase_orders as purchase_orders', 'purchase_orders.id', '=', 'requests.purchase_order_id')
                ->join('businesses as businesses', 'businesses.id', '=', 'purchase_orders.business_id')
                ->leftJoin('master_data_items as request_statuses', 'request_statuses.id', '=', 'requests.request_status_id')
                ->leftJoin('master_data_items as request_types', 'request_types.id', '=', 'requests.request_type_id')
                ->leftJoin('supplier_payment_records as records', 'records.supplier_payment_request_id', '=', 'requests.id')
                ->leftJoin('master_data_items as methods', 'methods.id', '=', 'records.payment_method_id')
                ->leftJoin('master_data_items as confirmation_statuses', 'confirmation_statuses.id', '=', 'records.confirmation_status_id')
                ->where('businesses.owner_user_id', $ownerUserId)
                ->whereIn('requests.purchase_order_id', $orderIds)
                ->orderByDesc('records.paid_at')
                ->orderByDesc('requests.created_at')
                ->get([
                    'requests.purchase_order_id', 'requests.id as payment_request_id',
                    'requests.requested_amount', 'requests.due_date',
                    'requests.description as request_description', 'request_statuses.value as request_status',
                    'request_types.value as request_type', 'records.id as payment_record_id',
                    'records.amount as paid_amount', 'records.payment_reference', 'records.paid_at',
                    'records.confirmed_at', 'records.notes as payment_notes', 'methods.value as payment_method',
                    'confirmation_statuses.value as confirmation_status',
                ])
                ->groupBy('purchase_order_id');

            $rfqPaymentsByOrder = DB::table('rfq_payment_transactions as payments')
                ->join('purchase_orders as purchase_orders', 'purchase_orders.quotation_id', '=', 'payments.quotation_id')
                ->join('businesses as businesses', 'businesses.id', '=', 'purchase_orders.business_id')
                ->join('quotations as quotations', 'quotations.id', '=', 'payments.quotation_id')
                ->where('businesses.owner_user_id', $ownerUserId)
                ->whereIn('purchase_orders.id', $orderIds)
                ->orderByDesc('payments.paid_at')
                ->get([
                    'purchase_orders.id as purchase_order_id',
                    'payments.id as payment_record_id', 'payments.amount as paid_amount',
                    'payments.payment_method', 'payments.transaction_reference as payment_reference',
                    'payments.paid_at', 'payments.reviewed_at as confirmed_at',
                    'payments.supplier_response as payment_notes', 'payments.status',
                    'quotations.total_amount as requested_amount',
                ])
                ->map(function (object $payment): object {
                    $payment->confirmation_status = match ($payment->status) {
                        'paid' => 'Confirmed', 'failed' => 'Rejected', default => 'Under Review',
                    };
                    $payment->request_type = 'Buyer payment';
                    return $payment;
                })
                ->groupBy('purchase_order_id');
        }

        foreach ($orders as $order) {
            $order->items = $itemsByOrder->get($order->id, collect())->values();
            $order->payment_history = $paymentsByOrder->get($order->id, collect())->values();

            $order->payment_history = $order->payment_history
                ->concat($rfqPaymentsByOrder->get($order->id, collect()))
                ->sortByDesc('paid_at')
                ->values();
        }

        $buyerPaymentHistory = $this->businessOwnerRfqPaymentHistory($ownerUserId);
        $summary = [
            'records' => $buyerPaymentHistory->count(),
            'pending' => $buyerPaymentHistory->where('transaction_status', 'pending')->count(),
            'verified_amount' => (float) $buyerPaymentHistory
                ->where('transaction_status', 'paid')
                ->sum(fn (object $payment): float => (float) $payment->amount),
            'remaining_amount' => (float) $buyerPaymentHistory
                ->unique('quotation_id')
                ->sum(fn (object $payment): float => (float) $payment->remaining_amount),
        ];

        return [
            'orders' => $orders,
            'summary' => $summary,
            'statusOptions' => $statusOptions,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'ownedBusinessCount' => DB::table('businesses')->where('owner_user_id', $ownerUserId)->count(),
            'buyerPaymentHistory' => $buyerPaymentHistory,
        ];
    }

    private function businessOwnerRfqPaymentHistory(int $ownerUserId)
    {
        return DB::table('rfq_payment_transactions as payments')
            ->join('rfqs as rfqs', 'rfqs.id', '=', 'payments.rfq_id')
            ->join('quotations as quotations', 'quotations.id', '=', 'payments.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'payments.supplier_profile_id')
            ->where('rfqs.created_by', $ownerUserId)
            ->orderByDesc('payments.created_at')
            ->select([
                'payments.id', 'payments.quotation_id', 'payments.amount',
                'payments.payment_method', 'payments.transaction_reference', 'payments.paid_at',
                'payments.screenshot_path', 'payments.status as transaction_status',
                'payments.supplier_response', 'payments.reviewed_at',
                'rfqs.rfq_number',
                'suppliers.supplier_name', 'quotations.total_amount as quotation_total',
            ])
            ->selectSub(DB::table('rfq_items as items')
                ->join('material_catalog as materials', 'materials.id', '=', 'items.material_catalog_id')
                ->select('materials.material_name')
                ->whereColumn('items.rfq_id', 'rfqs.id')
                ->limit(1), 'material_name')
            ->selectSub(DB::table('rfq_payment_transactions as totals')
                ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END)")
                ->whereColumn('totals.quotation_id', 'payments.quotation_id'), 'paid_total')
            ->selectSub(DB::table('rfq_payment_transactions as totals')
                ->selectRaw("SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END)")
                ->whereColumn('totals.quotation_id', 'payments.quotation_id'), 'pending_total')
            ->get()
            ->map(function (object $payment): object {
                $total = (float) ($payment->quotation_total ?? 0);
                $payment->paid_total = (float) ($payment->paid_total ?? 0);
                $payment->pending_total = (float) ($payment->pending_total ?? 0);
                $payment->remaining_amount = max(0, $total - $payment->paid_total);
                $payment->payment_status = $total > 0 && $payment->remaining_amount <= 0.009
                    ? 'Paid'
                    : ($payment->paid_total > 0
                        ? 'Partially Paid'
                        : ($payment->pending_total > 0 ? 'Payment Under Review' : 'Unpaid'));
                $payment->material_name = $payment->material_name ?? '—';
                $payment->screenshot_url = \Illuminate\Support\Facades\Storage::disk('public')->url($payment->screenshot_path);
                $payment->transaction_status_label = match ($payment->transaction_status) {
                    'paid' => 'Confirmed', 'failed' => 'Rejected', default => 'Under Review',
                };
                return $payment;
            });
    }

    public function supplierPurchaseOrderData(Request $request, int $supplierUserId): array
    {
        $supplierProfileId = DB::table('supplier_profiles')->where('user_id', $supplierUserId)->value('id');
        $buyerPaymentConfirmations = $supplierProfileId === null ? collect() : DB::table('rfq_payment_transactions as payments')
            ->join('rfqs as rfqs', 'rfqs.id', '=', 'payments.rfq_id')
            ->leftJoin('businesses as buyer_businesses', 'buyer_businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('users as buyer_users', 'buyer_users.id', '=', 'rfqs.created_by')
            ->where('payments.supplier_profile_id', $supplierProfileId)
            ->orderByDesc('payments.created_at')
            ->select([
                'payments.id', 'rfqs.rfq_number', 'buyer_businesses.business_name',
                'buyer_users.first_name', 'buyer_users.middle_name', 'buyer_users.last_name',
                'payments.amount', 'payments.payment_method', 'payments.paid_at',
                'payments.transaction_reference', 'payments.screenshot_path',
                'payments.status', 'payments.supplier_response', 'payments.reviewed_at',
            ])
            ->selectSub(DB::table('rfq_items as items')
                ->join('material_catalog as materials', 'materials.id', '=', 'items.material_catalog_id')
                ->select('materials.material_name')
                ->whereColumn('items.rfq_id', 'payments.rfq_id')
                ->limit(1), 'material_name')
            ->get()->map(function ($payment): object {
                $payment->buyer_name = trim(implode(' ', array_filter([
                    $payment->first_name,
                    $payment->middle_name,
                    $payment->last_name,
                ])));
                $payment->material_name = $payment->material_name ?? '—';
                $payment->screenshot_url = \Illuminate\Support\Facades\Storage::disk('public')->url($payment->screenshot_path);
                return $payment;
            });

        $orders = DB::table('purchase_orders as po')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'po.supplier_profile_id')
            ->join('businesses as businesses', 'businesses.id', '=', 'po.business_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'po.order_status_id')
            ->leftJoin('quotations as quotations', 'quotations.id', '=', 'po.quotation_id')
            ->leftJoin('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->leftJoin('rfqs as rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->where('suppliers.user_id', $supplierUserId)
            ->orderByDesc('po.order_date')
            ->orderByDesc('po.id')
            ->get([
                'po.id', 'po.po_number', 'po.quotation_id', 'po.order_date',
                'po.expected_delivery_date', 'po.total_amount', 'po.notes',
                'businesses.business_name', 'suppliers.supplier_name',
                'rfqs.rfq_number', 'rfqs.delivery_address', 'rfqs.payment_preference',
                'statuses.key as status_key', 'statuses.value as status_label',
            ]);

        $orderIds = $orders->pluck('id');
        $itemsByOrder = $orderIds->isEmpty() ? collect() : DB::table('purchase_order_items as lines')
            ->join('raw_materials as materials', 'materials.id', '=', 'lines.raw_material_id')
            ->join('measurement_units as units', 'units.id', '=', 'lines.measurement_unit_id')
            ->whereIn('lines.purchase_order_id', $orderIds)
            ->get([
                'lines.purchase_order_id', 'materials.material_name',
                'lines.ordered_quantity', 'units.unit_symbol', 'lines.unit_price', 'lines.line_total',
            ])->groupBy('purchase_order_id');

        $paymentsByOrder = $orderIds->isEmpty() ? collect() : DB::table('rfq_payment_transactions as payments')
            ->join('purchase_orders as po', 'po.quotation_id', '=', 'payments.quotation_id')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'po.supplier_profile_id')
            ->where('suppliers.user_id', $supplierUserId)
            ->whereIn('po.id', $orderIds)
            ->orderByDesc('payments.created_at')
            ->get([
                'po.id as purchase_order_id', 'payments.id', 'payments.amount',
                'payments.payment_method', 'payments.transaction_reference', 'payments.paid_at',
                'payments.screenshot_path', 'payments.status', 'payments.supplier_response',
                'payments.reviewed_at',
            ])->groupBy('purchase_order_id');

        foreach ($orders as $order) {
            $order->items = $itemsByOrder->get($order->id, collect())->values();
            $order->ref = $order->po_number;
            $order->rfq_ref = $order->rfq_number ?? '—';
            $order->business = $order->business_name;
            $order->date = $order->order_date;
            $order->amount = (float) $order->total_amount;
            $order->status = match ($order->status_key) {
                'pending' => 'Awaiting Confirmation', 'confirmed' => 'Confirmed',
                'processing' => 'Processing', 'shipped' => 'Shipped',
                'completed' => 'Delivered', 'cancelled' => 'Rejected',
                default => $order->status_label,
            };
            $order->item = $order->items->pluck('material_name')->implode(', ');
            $order->payment_terms = $order->payment_preference;
            $order->payment_history = $paymentsByOrder->get($order->id, collect())->map(fn ($payment) => [
                'id' => $payment->id,
                'amount' => $payment->amount,
                'method' => $payment->payment_method,
                'reference' => $payment->transaction_reference,
                'date' => $payment->paid_at,
                'receipt' => \Illuminate\Support\Facades\Storage::disk('public')->url($payment->screenshot_path),
                'status' => match ($payment->status) { 'paid' => 'Verified', 'failed' => 'Rejected', default => 'Under Review' },
                'supplier_note' => $payment->supplier_response,
                'verified_at' => $payment->reviewed_at,
            ])->values();
        }

        return [
            'orders' => $orders,
            'buyerPaymentConfirmations' => $buyerPaymentConfirmations,
        ];
    }

    private function businessOwnerPurchaseOrderQuery(int $ownerUserId): Builder
    {
        return DB::table('purchase_orders as purchase_orders')
            ->join('businesses as businesses', 'businesses.id', '=', 'purchase_orders.business_id')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_profile_id')
            ->leftJoin('users as supplier_users', 'supplier_users.id', '=', 'suppliers.user_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'purchase_orders.order_status_id')
            ->where('businesses.owner_user_id', $ownerUserId)
            ->select([
                'purchase_orders.id', 'purchase_orders.business_id', 'purchase_orders.po_number',
                'purchase_orders.order_date', 'purchase_orders.expected_delivery_date',
                'purchase_orders.total_amount', 'purchase_orders.notes', 'businesses.business_name',
                'suppliers.supplier_name', 'supplier_users.email as supplier_email',
                'statuses.key as status_key', 'statuses.value as status_label',
            ]);
    }
}
