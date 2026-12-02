<?php

namespace App\Http\Controllers\Web;

use App\Support\AdminDashboardAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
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

        return view('dashboards.index');
    }

    public function showModule(string $module): View
    {
        abort_unless(isset(self::MODULE_PERMISSIONS[$module]), 404);
        abort_unless(request()->user()->can(self::MODULE_PERMISSIONS[$module]), 403);

        return view('dashboards.module', [
            'moduleTitle' => Str::headline($module),
        ]);
    }
}
