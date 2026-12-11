<?php

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Read models and dashboard aggregates. */
class DashboardRepository
{
    public function platformCounts(): array
    {
        return [
            'businesses' => DB::table('businesses')->count(),
            'suppliers' => DB::table('supplier_profiles')->count(),
            'listings' => DB::table('supplier_material_listings')->count(),
            'notifications' => DB::table('notifications')->count(),
        ];
    }

    public function platformNotifications()
    {
        return DB::table('notifications as notifications')
            ->join('users', 'users.id', '=', 'notifications.user_id')
            ->leftJoin('master_data_items as types', 'types.id', '=', 'notifications.notification_type_id')
            ->select([
                'notifications.title', 'notifications.message', 'notifications.created_at',
                'notifications.read_at', 'users.first_name', 'users.last_name',
                'types.value as notification_type',
            ])
            ->latest('notifications.created_at')->limit(6)->get();
    }

    public function marketplaceData(int $ownerId): array
    {
        $listings = \App\Models\SupplierMaterialListing::query()
            ->with(['supplierProfile.user.media', 'material.category', 'material.measurementUnit', 'media', 'colors'])
            ->latest()->get();

        return [
            'listings' => $listings,
            'suppliers' => $listings->pluck('supplierProfile')->filter()->unique('id')->values(),
            'categories' => $listings->pluck('material.category')->filter()->unique('id')->values(),
            'businesses' => DB::table('businesses')->where('owner_user_id', $ownerId)
                ->orderBy('business_name')->get(['id', 'business_name']),
        ];
    }



    public function businessOwnerRfqData(int $ownerUserId): array
    {
        $rfqs = DB::table('rfqs as rfqs')
            ->join(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'rfqs.rfq_status_id'
            )
            ->where('rfqs.created_by', $ownerUserId)
            ->orderByDesc('rfqs.request_date')
            ->orderByDesc('rfqs.id')
            ->get([
                'rfqs.id',
                'rfqs.rfq_number',
                'rfqs.request_date',
                'rfqs.required_date',
                'rfqs.delivery_address',
                'rfqs.payment_preference',
                'rfqs.notes',
                'statuses.key as status_key',
                'statuses.value as status_label',
            ]);

        $ownerRfqs = $rfqs->map(function (object $rfq): array {
            $items = DB::table('rfq_items as items')
                ->join(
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
                ->where('items.rfq_id', $rfq->id)
                ->get([
                    'materials.material_name',
                    'materials.description',
                    'items.requested_quantity',
                    'items.specifications',
                    'units.unit_name',
                    'units.unit_symbol',
                ]);

            $firstItem = $items->first();

            $recipients = DB::table('rfq_recipients as recipients')
                ->join(
                    'supplier_profiles as suppliers',
                    'suppliers.id',
                    '=',
                    'recipients.supplier_profile_id'
                )
                ->leftJoin(
                    'master_data_items as response_statuses',
                    'response_statuses.id',
                    '=',
                    'recipients.response_status_id'
                )
                ->where('recipients.rfq_id', $rfq->id)
                ->get([
                    'suppliers.supplier_name',
                    'response_statuses.value as response_status',
                    'recipients.responded_at',
                ]);

            $quotationCount = DB::table('quotations as quotations')
                ->join(
                    'rfq_recipients as recipients',
                    'recipients.id',
                    '=',
                    'quotations.rfq_recipient_id'
                )
                ->where('recipients.rfq_id', $rfq->id)
                ->count();

            $quotes = DB::table('quotations as q')
                ->join('rfq_recipients as recipients', 'recipients.id', '=', 'q.rfq_recipient_id')
                ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'recipients.supplier_profile_id')
                ->leftJoin('supplier_payment_profiles as profiles', 'profiles.supplier_profile_id', '=', 'suppliers.id')
                ->leftJoin('rfq_payment_transactions as transactions', 'transactions.quotation_id', '=', 'q.id')
                ->where('recipients.rfq_id', $rfq->id)
                ->get(['q.id', 'q.quotation_number', 'q.payment_methods', 'q.payment_details', 'suppliers.supplier_name', 'profiles.methods as saved_methods', 'profiles.details as saved_details', 'transactions.status as payment_status'])
                ->map(function (object $quote): array {
                    $details = json_decode($quote->saved_details ?: $quote->payment_details ?: '{}', true) ?: [];
                    foreach (['kpay', 'wavepay', 'other'] as $wallet) {
                        $path = $details[$wallet]['qr_file'] ?? null;
                        if ($path && !str_starts_with($path, 'http')) {
                            $details[$wallet]['qr_url'] = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                        }
                    }
                    return [
                        'id' => $quote->id,
                        'number' => $quote->quotation_number,
                        'supplier' => $quote->supplier_name,
                        'methods' => json_decode($quote->saved_methods ?: $quote->payment_methods ?: '[]', true) ?: [],
                        'details' => $details,
                        'status' => $quote->payment_status === 'paid' ? 'Paid' : null,
                    ];
                })->values();

            $status = $rfq->status_label ?: 'Submitted';

            if ($quotes->contains(fn (array $quote): bool => $quote['status'] === 'Paid')) {
                $status = 'Paid';
            } elseif ($quotationCount > 0 && $status !== 'Closed') {
                $status = 'Quotation Received';
            } elseif (
                $quotationCount === 0
                && stripos((string) $status, 'closed') !== false
            ) {
                $status = 'Closed';
            } elseif ($quotationCount === 0) {
                $status = 'Awaiting Quotations';
            }

            return [
                'id' => $rfq->id,
                'ref' => $rfq->rfq_number,
                'supplier' => $recipients->pluck('supplier_name')->filter()->join(', ')
                    ?: 'No supplier selected',
                'date' => $rfq->request_date
                    ? substr((string) $rfq->request_date, 0, 10)
                    : null,
                'deadline' => $rfq->required_date,
                'item' => $firstItem->material_name ?? 'Multiple materials',
                'category' => 'Materials',
                'quantity' => $firstItem
                    ? (float) $firstItem->requested_quantity
                    : 0,
                'unit' => $firstItem
                    ? ($firstItem->unit_symbol ?: $firstItem->unit_name)
                    : '',
                'description' => $firstItem->description ?? '',
                'specifications' => $firstItem->specifications ?? '',
                'delivery_date' => $rfq->required_date,
                'delivery_address' => $rfq->delivery_address,
                'payment_preference' => $this->paymentPreferenceLabel(
                    $rfq->payment_preference
                ),
                'notes' => $rfq->notes,
                'quotation_count' => $quotationCount,
                'quotations' => $quotes,
                'status' => $status,
            ];
        });

        return ['ownerRfqs' => $ownerRfqs->values()];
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
            ->leftJoin('rfq_payment_transactions as payment_transactions', 'payment_transactions.quotation_id', '=', 'quotations.id')
            ->leftJoin('quotation_items as quote_items', function ($join): void {
                $join->on('quote_items.quotation_id', '=', 'quotations.id')
                    ->on('quote_items.rfq_item_id', '=', 'items.id');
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
                'rfqs.delivery_address',
                'rfqs.payment_preference',
                'rfqs.notes',
                'recipients.responded_at',
                'items.id as rfq_item_id',
                'businesses.business_name',
                'suppliers.supplier_name',
                'materials.material_name',
                'materials.description',
                'items.requested_quantity',
                'items.specifications',
                'units.id as measurement_unit_id',
                'units.unit_name',
                'units.unit_symbol',
                'quotations.id as quotation_id',
                'quotations.quotation_number',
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
                'payment_transactions.status as payment_record_status',
                'quote_items.unit_price',
                'quote_items.offered_quantity',
            ]);

        $incoming = $rows->map(fn(object $rfq): array => [
                'id' => $rfq->id,
                'rfq_id' => $rfq->id,
                'rfq_recipient_id' => $rfq->rfq_recipient_id,
                'rfq_item_id' => $rfq->rfq_item_id,
                'measurement_unit_id' => $rfq->measurement_unit_id,
                'ref' => $rfq->rfq_number,
                'business' => $rfq->business_name ?: 'Business owner',
                'date' => $rfq->request_date
                    ? substr((string) $rfq->request_date, 0, 10)
                    : null,
                'deadline' => $rfq->quotation_deadline,
                'item' => $rfq->material_name ?: 'Material request',
                'category' => 'Materials',
                'quantity' => (float) ($rfq->requested_quantity ?? 0),
                'unit' => $rfq->unit_symbol ?: $rfq->unit_name ?: '',
                'description' => $rfq->description ?? '',
                'specifications' => $rfq->specifications ?? '',
                'delivery_date' => $rfq->required_date,
                'delivery_address' => $rfq->delivery_address ?? '',
                'payment_preference' => $this->paymentPreferenceLabel(
                    $rfq->payment_preference
                ),
                'notes' => $rfq->notes ?? '',
                'status' => $rfq->payment_record_status === 'paid' ? 'Paid' : ($rfq->unit_price !== null
                    ? match ($rfq->quotation_status_key) {
                        'pending' => 'Quotation Submitted',
                        'approved' => 'Accepted',
                        'rejected' => 'Declined',
                        default => 'New',
                    }
                    : ($rfq->response_status_key === 'rejected'
                        ? 'Rejected by Supplier'
                        : 'New')),
            ]);

        $history = $rows
            ->filter(fn(object $rfq): bool => $rfq->unit_price !== null
                || $rfq->response_status_key === 'rejected')
            ->map(function (object $rfq): array {
                $status = $rfq->payment_record_status === 'paid' ? 'Paid' : match ($rfq->quotation_status_key) {
                    'pending' => 'Submitted',
                    'approved' => 'Accepted',
                    'rejected' => 'Declined',
                    default => 'Rejected by Supplier',
                };

                return [
                    'id' => $rfq->quotation_id ?? $rfq->rfq_recipient_id,
                    'rfq_ref' => $rfq->rfq_number,
                    'business' => $rfq->business_name ?: 'Business owner',
                    'item' => $rfq->material_name ?: 'Material request',
                    'quantity' => (float) ($rfq->offered_quantity ?? $rfq->requested_quantity ?? 0),
                    'unit' => $rfq->unit_symbol ?: $rfq->unit_name ?: '',
                    'unit_price' => (float) ($rfq->unit_price ?? 0),
                    'total' => (float) ($rfq->unit_price ?? 0)
                        * (float) ($rfq->offered_quantity ?? 0),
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
            ->leftJoin('rfq_items as items', 'items.rfq_id', '=', 'rfqs.id')
            ->leftJoin('material_catalog as materials', 'materials.id', '=', 'items.material_catalog_id')
            ->where('payments.supplier_profile_id', $supplierProfileId)
            ->orderByDesc('payments.created_at')
            ->get(['payments.id', 'payments.amount', 'payments.payment_method', 'payments.transaction_reference', 'payments.paid_at', 'payments.screenshot_path', 'payments.status', 'payments.supplier_response', 'rfqs.rfq_number', 'materials.material_name'])
            ->map(fn ($payment) => [
                'id' => $payment->id, 'amount' => $payment->amount,
                'method' => $payment->payment_method, 'reference' => $payment->transaction_reference,
                'paid_at' => $payment->paid_at, 'rfq' => $payment->rfq_number,
                'item' => $payment->material_name, 'status' => $payment->status,
                'response' => $payment->supplier_response,
                'screenshot_url' => \Illuminate\Support\Facades\Storage::disk('public')->url($payment->screenshot_path),
            ])->values()->all();

        return [
            'incoming' => $incoming->values()->all(),
            'history' => $history,
            'payments' => $payments,
        ];
    }

    public function paymentPreferenceLabel(?string $preference): string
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

    public function businessOwnerPurchaseOrderQuery(int $ownerUserId): Builder
    {
        return DB::table('purchase_orders as purchase_orders')
            ->join(
                'businesses as businesses',
                'businesses.id',
                '=',
                'purchase_orders.business_id'
            )
            ->join(
                'supplier_profiles as suppliers',
                'suppliers.id',
                '=',
                'purchase_orders.supplier_profile_id'
            )
            ->leftJoin(
                'users as supplier_users',
                'supplier_users.id',
                '=',
                'suppliers.user_id'
            )
            ->leftJoin(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'purchase_orders.order_status_id'
            )
            ->where('businesses.owner_user_id', $ownerUserId)
            ->select([
                'purchase_orders.id',
                'purchase_orders.business_id',
                'purchase_orders.po_number',
                'purchase_orders.order_date',
                'purchase_orders.expected_delivery_date',
                'purchase_orders.total_amount',
                'purchase_orders.notes',
                'businesses.business_name',
                'suppliers.supplier_name',
                'supplier_users.email as supplier_email',
                'statuses.key as status_key',
                'statuses.value as status_label',
            ]);
    }

    public function businessOwnerPurchaseOrderOverview(int $ownerUserId): array
    {
        $orders = $this->businessOwnerPurchaseOrderQuery($ownerUserId);

        $monthlyValues = array_fill(1, 12, 0.0);

        $yearOrders = (clone $orders)
            ->whereBetween('purchase_orders.order_date', [
                now()->startOfYear()->toDateString(),
                now()->endOfYear()->toDateString(),
            ])
            ->get([
                'purchase_orders.order_date',
                'purchase_orders.total_amount',
            ]);

        foreach ($yearOrders as $order) {
            $month = (int) \Illuminate\Support\Carbon::parse(
                $order->order_date
            )->format('n');

            $monthlyValues[$month] += (float) $order->total_amount / 1_000_000;
        }

        return [
            'total_value' => (float) (clone $orders)
                ->sum('purchase_orders.total_amount'),
            'total_orders' => (clone $orders)
                ->count('purchase_orders.id'),
            'monthly_values' => $monthlyValues,
            'orders' => (clone $orders)
                ->orderByDesc('purchase_orders.order_date')
                ->orderByDesc('purchase_orders.id')
                ->limit(3)
                ->get(),
        ];
    }

    public function businessOwnerPurchaseOrderData(
        Request $request,
        int $ownerUserId
    ): array {
        $baseQuery = $this->businessOwnerPurchaseOrderQuery($ownerUserId);

        $statusOptions = DB::table('master_data_items as statuses')
            ->join(
                'master_data_categories as categories',
                'categories.id',
                '=',
                'statuses.master_data_category_id'
            )
            ->where('categories.key', 'order-status')
            ->where('statuses.is_active', true)
            ->orderBy('statuses.sort_order')
            ->get(['statuses.key', 'statuses.value']);

        $statusFilter = $request->query('status', 'all');

        if (!is_string($statusFilter)) {
            $statusFilter = 'all';
        } elseif (
            $statusFilter !== 'all'
            && !$statusOptions->contains('key', $statusFilter)
        ) {
            $statusFilter = 'all';
        }

        $search = $request->query('search', '');
        $search = is_string($search)
            ? Str::substr(trim($search), 0, 100)
            : '';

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

        if ($orderIds->isNotEmpty()) {
            $itemsByOrder = DB::table('purchase_order_items as lines')
                ->join(
                    'purchase_orders as purchase_orders',
                    'purchase_orders.id',
                    '=',
                    'lines.purchase_order_id'
                )
                ->join(
                    'businesses as businesses',
                    'businesses.id',
                    '=',
                    'purchase_orders.business_id'
                )
                ->join(
                    'raw_materials as materials',
                    'materials.id',
                    '=',
                    'lines.raw_material_id'
                )
                ->join(
                    'measurement_units as units',
                    'units.id',
                    '=',
                    'lines.measurement_unit_id'
                )
                ->where('businesses.owner_user_id', $ownerUserId)
                ->whereIn('lines.purchase_order_id', $orderIds)
                ->get([
                    'lines.purchase_order_id',
                    'materials.material_name',
                    'lines.ordered_quantity',
                    'units.unit_symbol',
                    'lines.unit_price',
                    'lines.line_total',
                ])
                ->groupBy('purchase_order_id');

            $paymentsByOrder = DB::table('supplier_payment_requests as requests')
                ->join(
                    'purchase_orders as purchase_orders',
                    'purchase_orders.id',
                    '=',
                    'requests.purchase_order_id'
                )
                ->join(
                    'businesses as businesses',
                    'businesses.id',
                    '=',
                    'purchase_orders.business_id'
                )
                ->leftJoin(
                    'master_data_items as request_statuses',
                    'request_statuses.id',
                    '=',
                    'requests.request_status_id'
                )
                ->leftJoin(
                    'master_data_items as request_types',
                    'request_types.id',
                    '=',
                    'requests.request_type_id'
                )
                ->leftJoin(
                    'supplier_payment_records as records',
                    'records.supplier_payment_request_id',
                    '=',
                    'requests.id'
                )
                ->leftJoin(
                    'master_data_items as methods',
                    'methods.id',
                    '=',
                    'records.payment_method_id'
                )
                ->leftJoin(
                    'master_data_items as confirmation_statuses',
                    'confirmation_statuses.id',
                    '=',
                    'records.confirmation_status_id'
                )
                ->where('businesses.owner_user_id', $ownerUserId)
                ->whereIn('requests.purchase_order_id', $orderIds)
                ->orderByDesc('records.paid_at')
                ->orderByDesc('requests.created_at')
                ->get([
                    'requests.purchase_order_id',
                    'requests.id as payment_request_id',
                    'requests.requested_amount',
                    'requests.due_date',
                    'requests.description as request_description',
                    'request_statuses.value as request_status',
                    'request_types.value as request_type',
                    'records.id as payment_record_id',
                    'records.amount as paid_amount',
                    'records.payment_reference',
                    'records.paid_at',
                    'records.confirmed_at',
                    'records.notes as payment_notes',
                    'methods.value as payment_method',
                    'confirmation_statuses.value as confirmation_status',
                ])
                ->groupBy('purchase_order_id');
        }

        foreach ($orders as $order) {
            $order->items = $itemsByOrder
                ->get($order->id, collect())
                ->values();

            $order->payment_history = $paymentsByOrder
                ->get($order->id, collect())
                ->values();
        }

        $summaryQuery = $this->businessOwnerPurchaseOrderQuery($ownerUserId);

        $summary = [
            'total' => (clone $summaryQuery)
                ->count('purchase_orders.id'),
            'pending' => (clone $summaryQuery)
                ->where('statuses.key', 'pending')
                ->count('purchase_orders.id'),
            'in_progress' => (clone $summaryQuery)
                ->whereIn('statuses.key', ['confirmed', 'processing', 'shipped'])
                ->count('purchase_orders.id'),
            'total_value' => (float) (clone $summaryQuery)
                ->sum('purchase_orders.total_amount'),
        ];

        return [
            'orders' => $orders,
            'summary' => $summary,
            'statusOptions' => $statusOptions,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'ownedBusinessCount' => DB::table('businesses')
                ->where('owner_user_id', $ownerUserId)
                ->count(),
        ];
    }

    public function businessManagementData(): array
    {
        $businesses = DB::table('businesses as businesses')
            ->join(
                'users as owners',
                'owners.id',
                '=',
                'businesses.owner_user_id'
            )
            ->leftJoin(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'businesses.business_status_id'
            )
            ->select([
                'businesses.id',
                'businesses.business_name',
                'businesses.business_code',
                'businesses.business_email',
                'businesses.business_phone',
                'businesses.created_at',
                'owners.first_name as owner_first_name',
                'owners.last_name as owner_last_name',
                'owners.email as owner_email',
                'statuses.value as status',
                'statuses.key as status_key',
            ])
            ->latest('businesses.created_at')
            ->get();

        $statusCounts = DB::table('businesses as businesses')
            ->leftJoin(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'businesses.business_status_id'
            )
            ->selectRaw('statuses.key as status_key, COUNT(*) as total')
            ->groupBy('statuses.key')
            ->pluck('total', 'status_key');

        return [
            'metrics' => [
                'total' => $businesses->count(),
                'active' => (int) ($statusCounts['active'] ?? 0),
                'inactive' => (int) ($statusCounts['inactive'] ?? 0),
                'suspended' => (int) ($statusCounts['suspended'] ?? 0),
            ],
            'businesses' => $businesses->map(function ($business) {
                $business->owner_name = trim(
                    $business->owner_first_name . ' ' . $business->owner_last_name
                ) ?: '—';

                $business->initials = Str::of($business->business_name)
                    ->explode(' ')
                    ->filter()
                    ->take(2)
                    ->map(fn($part) => Str::upper(Str::substr($part, 0, 1)))
                    ->implode('');

                return $business;
            }),
        ];
    }

    public function supplierManagementData(): array
    {
        $suppliers = DB::table('supplier_profiles as suppliers')
            ->join('users', 'users.id', '=', 'suppliers.user_id')
            ->leftJoin(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'suppliers.supplier_status_id'
            )
            ->leftJoin(
                'supplier_material_listings as listings',
                'listings.supplier_profile_id',
                '=',
                'suppliers.id'
            )
            ->select([
                'suppliers.supplier_name',
                'suppliers.supplier_code',
                'users.email',
                'statuses.value as status',
                'suppliers.created_at',
            ])
            ->selectRaw('COUNT(listings.id) as listing_count')
            ->groupBy(
                'suppliers.id',
                'suppliers.supplier_name',
                'suppliers.supplier_code',
                'users.email',
                'statuses.value',
                'suppliers.created_at'
            )
            ->latest('suppliers.created_at')
            ->limit(12)
            ->get();

        return [
            'metrics' => [
                [
                    'label' => 'Supplier accounts',
                    'value' => DB::table('supplier_profiles')->count(),
                ],
                [
                    'label' => 'Material listings',
                    'value' => DB::table('supplier_material_listings')->count(),
                ],
                [
                    'label' => 'Supplier accounts this month',
                    'value' => DB::table('supplier_profiles')
                        ->where('created_at', '>=', now()->startOfMonth())
                        ->count(),
                ],
            ],
            'columns' => [
                'Supplier',
                'Code',
                'Account email',
                'Listings',
                'Status',
                'Joined',
            ],
            'rows' => $suppliers->map(fn($supplier) => [
                $supplier->supplier_name,
                $supplier->supplier_code,
                $supplier->email,
                $supplier->listing_count,
                $supplier->status ?: '—',
                $supplier->created_at,
            ]),
            'empty' => 'No supplier profiles have been created yet.',
        ];
    }

    public function marketplaceMonitoringData(): array
    {
        $listings = DB::table('supplier_material_listings as listings')
            ->join(
                'supplier_profiles as suppliers',
                'suppliers.id',
                '=',
                'listings.supplier_profile_id'
            )
            ->join(
                'material_catalog as materials',
                'materials.id',
                '=',
                'listings.material_catalog_id'
            )
            ->leftJoin(
                'master_data_items as review_statuses',
                'review_statuses.id',
                '=',
                'listings.listing_review_status_id'
            )
            ->leftJoin(
                'master_data_items as availability_statuses',
                'availability_statuses.id',
                '=',
                'listings.availability_status_id'
            )
            ->select([
                'materials.material_name',
                'suppliers.supplier_name',
                'listings.unit_price',
                'review_statuses.value as review_status',
                'availability_statuses.value as availability_status',
                'listings.created_at',
            ])
            ->latest('listings.created_at')
            ->limit(12)
            ->get();

        $reviewStatuses = DB::table('supplier_material_listings as listings')
            ->join(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'listings.listing_review_status_id'
            )
            ->select([
                'statuses.key as status_key',
                'statuses.value as status',
            ])
            ->selectRaw('COUNT(*) as total')
            ->groupBy('statuses.key', 'statuses.value')
            ->orderBy('statuses.value')
            ->get();

        $reviewStatusCounts = $reviewStatuses->pluck('total', 'status_key');

        return [
            'metrics' => [
                [
                    'label' => 'Material listings',
                    'value' => DB::table('supplier_material_listings')->count(),
                ],
                [
                    'label' => 'Suppliers represented',
                    'value' => DB::table('supplier_material_listings')
                        ->distinct()
                        ->count('supplier_profile_id'),
                ],
                [
                    'label' => 'Materials listed',
                    'value' => DB::table('supplier_material_listings')
                        ->distinct()
                        ->count('material_catalog_id'),
                ],
                [
                    'label' => 'Awaiting review',
                    'value' => (int) ($reviewStatusCounts['pending'] ?? 0),
                ],
            ],
            'columns' => [
                'Material',
                'Supplier',
                'Unit price',
                'Review status',
                'Availability',
                'Listed',
            ],
            'rows' => $listings->map(fn($listing) => [
                $listing->material_name,
                $listing->supplier_name,
                $listing->unit_price === null
                ? '—'
                : number_format((float) $listing->unit_price, 2),
                $listing->review_status ?: '—',
                $listing->availability_status ?: '—',
                $listing->created_at,
            ]),
            'summary' => $reviewStatuses->map(fn($status) => [
                'key' => $status->status_key,
                'label' => $status->status,
                'value' => (int) $status->total,
            ]),
            'empty' => 'No supplier listings are available to monitor.',
        ];
    }

    public function reportsAnalyticsData(): array
    {
        $periodStart = now()->startOfMonth()->subMonths(5);

        $monthlyActivity = collect(range(0, 5))
            ->map(function (int $offset) use ($periodStart): array {
                $month = $periodStart->copy()->addMonths($offset);

                return [
                    'key' => $month->format('Y-m'),
                    'label' => $month->format('M'),
                    'businesses' => 0,
                    'suppliers' => 0,
                    'listings' => 0,
                ];
            })
            ->keyBy('key')
            ->all();

        foreach ([
            'businesses' => 'businesses',
            'suppliers' => 'supplier_profiles',
            'listings' => 'supplier_material_listings',
        ] as $activityKey => $table) {
            DB::table($table)
                ->whereBetween('created_at', [$periodStart, now()])
                ->pluck('created_at')
                ->each(function ($createdAt) use (&$monthlyActivity, $activityKey): void {
                    $monthKey = \Illuminate\Support\Carbon::parse(
                        $createdAt
                    )->format('Y-m');

                    if (isset($monthlyActivity[$monthKey])) {
                        $monthlyActivity[$monthKey][$activityKey]++;
                    }
                });
        }

        $monthlyActivity = collect($monthlyActivity)
            ->map(function (array $month): array {
                $month['total'] = $month['businesses']
                    + $month['suppliers']
                    + $month['listings'];

                return $month;
            })
            ->values();

        return [
            'metrics' => [
                [
                    'label' => 'Businesses',
                    'value' => DB::table('businesses')->count(),
                ],
                [
                    'label' => 'Supplier profiles',
                    'value' => DB::table('supplier_profiles')->count(),
                ],
                [
                    'label' => 'Material listings',
                    'value' => DB::table('supplier_material_listings')->count(),
                ],
            ],
            'monthly_activity' => $monthlyActivity,
        ];
    }
}
