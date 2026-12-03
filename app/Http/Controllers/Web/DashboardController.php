<?php

namespace App\Http\Controllers\Web;

use App\Support\AdminDashboardAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController
{
    private const MODULE_PERMISSIONS = [
        'supplier-material-listings' => 'manage material listings',
        'supplier-material-requests' => 'view material requests',
        'shipments-delivery' => 'view shipments and delivery',
        'platform-business-management' => 'manage system permissions',
        'platform-supplier-management' => 'manage system permissions',
        'marketplace-monitoring' => 'manage system permissions',
        'reports-activity-logs' => 'manage system permissions',
        'supplier-marketplace' => 'view supplier marketplace',
        'rfqs' => 'view rfqs',
        'quotations' => 'view quotations',
        'purchase-orders' => 'view purchase orders',
        'purchase-history' => 'view purchase history',
        'goods-receiving' => 'view goods receiving',
        'inventory' => 'view inventory',
        'raw-materials' => 'view raw materials',
        'products' => 'view products',
        'manufacturing' => 'view manufacturing',
        'customers' => 'view customers',
        'sales' => 'view sales',
        'sales-history' => 'view sales history',
        'payments' => 'view payments',
        'payment-history' => 'view payment history',
        'expenses' => 'view expenses',
        'employee-wages' => 'view employee wages',
        'employees' => 'view employees',
        'reports' => 'view reports',
        'business-profile' => 'view business profile',
        'production-tasks' => 'view production tasks',
        'production-progress' => 'view production progress',
        'material-usage' => 'record material usage',
        'quality-control' => 'view quality control',
        'daily-reports' => 'submit daily reports',
    ];

    public function __invoke(): View|RedirectResponse
    {
        if (request()->routeIs('dashboard')) {
            return redirect()->to(AdminDashboardAccess::dashboardUrlFor(request()->user()));
        }

        $platformAdmin = request()->user()->can('manage system permissions');
        $platformCounts = $platformAdmin
            ? [
                'businesses' => DB::table('businesses')->count(),
                'suppliers' => DB::table('supplier_profiles')->count(),
                'listings' => DB::table('supplier_material_listings')->count(),
                'notifications' => DB::table('notifications')->count(),
            ]
            : [];
        $platformNotifications = $platformAdmin
            ? DB::table('notifications as notifications')
                ->join('users', 'users.id', '=', 'notifications.user_id')
                ->leftJoin('master_data_items as types', 'types.id', '=', 'notifications.notification_type_id')
                ->select([
                    'notifications.title',
                    'notifications.message',
                    'notifications.created_at',
                    'notifications.read_at',
                    'users.first_name',
                    'users.last_name',
                    'types.value as notification_type',
                ])
                ->latest('notifications.created_at')
                ->limit(6)
                ->get()
            : collect();

        return view('dashboards.index', compact('platformCounts', 'platformNotifications'));
    }

    public function showModule(string $roleSlug, string $module): View
    {
        abort_unless(isset(self::MODULE_PERMISSIONS[$module]), 404);
        abort_unless(request()->user()->can(self::MODULE_PERMISSIONS[$module]), 403);

        $moduleTitles = [
            'platform-business-management' => 'Business Management',
            'platform-supplier-management' => 'Supplier Management',
            'marketplace-monitoring' => 'Marketplace Monitoring',
            'reports-activity-logs' => 'Reports & Analytics',
        ];

        $platformData = match ($module) {
            'platform-business-management' => $this->businessManagementData(),
            'platform-supplier-management' => $this->supplierManagementData(),
            'marketplace-monitoring' => $this->marketplaceMonitoringData(),
            'reports-activity-logs' => $this->reportsAnalyticsData(),
            default => null,
        };
        $moduleViews = [
            'platform-business-management' => 'platform_admin.business_account_management',
            'platform-supplier-management' => 'platform_admin.supplier_account_management',
            'marketplace-monitoring' => 'platform_admin.marketplace_monitoring',
            'reports-activity-logs' => 'platform_admin.reports_analytics',
        ];

        return view($moduleViews[$module] ?? 'dashboards.module', [
            'moduleTitle' => $moduleTitles[$module] ?? str($module)->headline(),
            'platformData' => $platformData,
            'roleSlug' => $roleSlug,
        ]);
    }

    public function updateBusinessStatus(Request $request, string $roleSlug, int $business): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $statusId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'business-status')
            ->where('items.key', $validated['status'])
            ->value('items.id');

        abort_unless($statusId, 409, 'The requested business status is not configured.');

        $businessQuery = DB::table('businesses')->where('id', $business);
        abort_unless($businessQuery->exists(), 404);

        $businessQuery->update([
            'business_status_id' => $statusId,
            'updated_at' => now(),
        ]);

        $statusLabel = $validated['status'] === 'active' ? 'active' : 'suspended';

        return redirect()
            ->route('role.module', ['roleSlug' => $roleSlug, 'module' => 'platform-business-management'])
            ->with('success', "Business account status updated to {$statusLabel}.");
    }

    private function businessManagementData(): array
    {
        $businesses = DB::table('businesses as businesses')
            ->join('users as owners', 'owners.id', '=', 'businesses.owner_user_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'businesses.business_status_id')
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
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'businesses.business_status_id')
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
                $business->owner_name = trim($business->owner_first_name.' '.$business->owner_last_name) ?: '—';
                $business->initials = Str::of($business->business_name)
                    ->explode(' ')
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))
                    ->implode('');

                return $business;
            }),
        ];
    }

    private function supplierManagementData(): array
    {
        $suppliers = DB::table('supplier_profiles as suppliers')
            ->join('users', 'users.id', '=', 'suppliers.user_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'suppliers.supplier_status_id')
            ->leftJoin('supplier_material_listings as listings', 'listings.supplier_profile_id', '=', 'suppliers.id')
            ->select([
                'suppliers.supplier_name',
                'suppliers.supplier_code',
                'users.email',
                'statuses.value as status',
                'suppliers.created_at',
            ])
            ->selectRaw('COUNT(listings.id) as listing_count')
            ->groupBy('suppliers.id', 'suppliers.supplier_name', 'suppliers.supplier_code', 'users.email', 'statuses.value', 'suppliers.created_at')
            ->latest('suppliers.created_at')
            ->limit(12)
            ->get();

        return [
            'metrics' => [
                ['label' => 'Supplier accounts', 'value' => DB::table('supplier_profiles')->count()],
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
                ['label' => 'Supplier accounts this month', 'value' => DB::table('supplier_profiles')->where('created_at', '>=', now()->startOfMonth())->count()],
            ],
            'columns' => ['Supplier', 'Code', 'Account email', 'Listings', 'Status', 'Joined'],
            'rows' => $suppliers->map(fn ($supplier) => [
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

    private function marketplaceMonitoringData(): array
    {
        $listings = DB::table('supplier_material_listings as listings')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
            ->leftJoin('master_data_items as review_statuses', 'review_statuses.id', '=', 'listings.listing_review_status_id')
            ->leftJoin('master_data_items as availability_statuses', 'availability_statuses.id', '=', 'listings.availability_status_id')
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
            ->join('master_data_items as statuses', 'statuses.id', '=', 'listings.listing_review_status_id')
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
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
                ['label' => 'Suppliers represented', 'value' => DB::table('supplier_material_listings')->distinct()->count('supplier_profile_id')],
                ['label' => 'Materials listed', 'value' => DB::table('supplier_material_listings')->distinct()->count('material_catalog_id')],
                ['label' => 'Awaiting review', 'value' => (int) ($reviewStatusCounts['pending'] ?? 0)],
            ],
            'columns' => ['Material', 'Supplier', 'Unit price', 'Review status', 'Availability', 'Listed'],
            'rows' => $listings->map(fn ($listing) => [
                $listing->material_name,
                $listing->supplier_name,
                $listing->unit_price === null ? '—' : number_format((float) $listing->unit_price, 2),
                $listing->review_status ?: '—',
                $listing->availability_status ?: '—',
                $listing->created_at,
            ]),
            'summary' => $reviewStatuses->map(fn ($status) => [
                'key' => $status->status_key,
                'label' => $status->status,
                'value' => (int) $status->total,
            ]),
            'empty' => 'No supplier listings are available to monitor.',
        ];
    }

    private function reportsAnalyticsData(): array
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
                    $monthKey = \Illuminate\Support\Carbon::parse($createdAt)->format('Y-m');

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
                ['label' => 'Businesses', 'value' => DB::table('businesses')->count()],
                ['label' => 'Supplier profiles', 'value' => DB::table('supplier_profiles')->count()],
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
            ],
            'monthly_activity' => $monthlyActivity,
        ];
    }

}
