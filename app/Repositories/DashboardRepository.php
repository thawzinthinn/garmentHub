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
