<?php

namespace App\Http\Controllers\Web;

use App\Support\AdminDashboardAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class DashboardController
{
    public function __construct(private readonly \App\Services\DashboardService $dashboard)
    {
    }

    public function __invoke(): View|RedirectResponse
    {
        if (request()->routeIs('dashboard')) {
            return redirect()->to(
                AdminDashboardAccess::dashboardUrlFor(request()->user())
            );
        }

        $user = request()->user();

        $platformAdmin = $user->can('manage system permissions');

        $homeData = $this->dashboard->dashboardHomeData(
            (int) $user->getKey(),
            $platformAdmin,
            $user->can('view reports')
        );

        return view('dashboards.index', $homeData);
    }


    public function showModule(string $roleSlug, string $module): View
    {
        // Get module configuration.
        $moduleConfig = config("dashboard.modules.{$module}");

        // Reject modules that are not registered in config/dashboard.php.
        abort_unless(is_array($moduleConfig), 404);

        // Temporary UI preview access:
        // Allow the Employer role to open only the daily-reports page.
        // Remove this exception when the proper permission is assigned.
        $isEmployerReportsPreview = (
            $module === 'daily-reports'
            && Str::beforeLast($roleSlug, '--') === 'employer'
        );

        // Check permission for all other modules.
        abort_unless(
            $isEmployerReportsPreview
            || request()->user()->can($moduleConfig['permission']),
            403
        );

        $isBusinessOwner = Str::beforeLast($roleSlug, '--') === 'business-owner';

        // Default view comes from config/dashboard.php.
        $moduleView = $moduleConfig['view'];

        // Default page data.
        $viewData = [
            'moduleTitle' => $moduleConfig['title'],
            'platformData' => null,
            'roleSlug' => $roleSlug,

            // Empty data for the Production Reports UI.
            // No fake records are added.
            'productionReports' => [],
            'monthlyOutput' => [],
        ];

        // Platform Admin data.
        $viewData['platformData'] = match ($module) {
            'platform-business-management' => $this->dashboard->businessManagementData(),
            'platform-supplier-management' => $this->dashboard->supplierManagementData(),
            'marketplace-monitoring' => $this->dashboard->marketplaceMonitoringData(),
            'reports-activity-logs' => $this->dashboard->reportsAnalyticsData(),
            default => null,
        };

        // Business Owner RFQs.
        if ($module === 'rfqs' && $isBusinessOwner) {
            $moduleView = 'business_owner.rfqs';

            $viewData += $this->dashboard->businessOwnerRfqData(
                (int) request()->user()->getKey()
            );
        }

        // Supplier incoming RFQ requests.
        if ($module === 'supplier-material-requests') {
            $supplierRfqData = $this->dashboard->supplierRfqData(
                (int) request()->user()->getKey()
            );
            $viewData['incomingRfqRequests'] = $supplierRfqData['incoming'];
            $viewData['quotationHistory'] = $supplierRfqData['history'];
            $viewData['supplierPayments'] = $supplierRfqData['payments'];
        }

        // Business Owner Supplier Marketplace.
        if ($module === 'supplier-marketplace' && $isBusinessOwner) {
            $moduleView = 'business_owner.supplier_marketplace';

            $viewData += $this->dashboard->marketplaceData((int) request()->user()->getKey());
        }

        // Business Owner Purchase Orders and Purchase History.
        if (
            in_array($module, ['purchase-orders', 'purchase-history'], true)
            && $isBusinessOwner
        ) {
            $viewData += $this->dashboard->businessOwnerPurchaseOrderData(
                request(),
                (int) request()->user()->getKey()
            );

            if ($module === 'purchase-history') {
                $moduleView = 'business_owner.purchase_history';
            } else {
                $moduleView = 'business_owner.purchase_orders';
            }
        }

        // Business Owner Join Requests.
        if ($module === 'access-requests' && $isBusinessOwner) {
            $moduleView = 'business_owner.join_requests';
        }

        // Return the selected module view.
        return view($moduleView, $viewData);
    }














}
