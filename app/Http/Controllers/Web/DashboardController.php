<?php

namespace App\Http\Controllers\Web;

use App\Support\AdminDashboardAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use App\Services\ProductionPlans;
use App\Services\RawMaterials;
use App\Services\GoodsReceiving;
use App\Services\ReportsAnalytics;
use App\Services\SupplierDashboardData;
use App\Services\AccessRequests;

class DashboardController
{
    public function __construct(
        private readonly \App\Services\DashboardService $dashboard,
        private readonly ProductionPlans $productionPlans,
        private readonly RawMaterials $rawMaterials,
        private readonly GoodsReceiving $goodsReceiving,
        private readonly ReportsAnalytics $reportsAnalytics,
        private readonly SupplierDashboardData $supplierDashboardData,
        private readonly AccessRequests $accessRequests
    )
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

        if ($user->account_type === 'employee') {
            $employeeAccessStatus = $this->dashboard->employeeBusinessAccessStatus((int) $user->getKey());

            if ($employeeAccessStatus !== 'approved') {
                return view('dashboards.employee-pending', [
                    'employeeApprovalPending' => true,
                    'employeeApprovalStatus' => $employeeAccessStatus,
                    'employeeAvailableBusinessOwners' => in_array($employeeAccessStatus, ['not_requested', 'rejected', 'removed'], true)
                        ? $this->accessRequests->availableBusinessOwnersForEmployee((int) $user->getKey())
                        : [],
                ]);
            }
        }

        $platformAdmin = $user->can('manage system permissions');

        $homeData = $this->dashboard->dashboardHomeData(
            (int) $user->getKey(),
            $platformAdmin,
            $user->can('view reports')
        );

        if ($user->account_type === 'employee') {
            $employeeId = (int) $user->getKey();
            $plans = $user->can('view production tasks')
                ? $this->productionPlans->forEmployee($employeeId)
                : [];
            $monthlyOutput = $user->can('view production tasks')
                ? $this->productionPlans->productionReportData($employeeId)['monthlyOutput']
                : [];
            $materials = $user->can('view raw materials')
                ? $this->rawMaterials->stockBalancesForEmployee($employeeId)
                : [];
            $lowStockMaterials = $user->can('view low stock alerts')
                ? $this->rawMaterials->lowStockMaterialsForEmployee($employeeId)
                : [];
            $receivedTransfers = $user->can('view goods receiving')
                ? array_values(array_filter(
                    $this->goodsReceiving->getIndexData()['transferredRequests'],
                    fn (array $transfer): bool => ! empty($transfer['received_at'])
                ))
                : [];
            usort(
                $receivedTransfers,
                fn (array $left, array $right): int => strcmp(
                    (string) $right['received_at'],
                    (string) $left['received_at']
                )
            );

            $homeData['employeeDashboard'] = [
                'plans' => $plans,
                'active_plan_count' => count(array_filter(
                    $plans,
                    fn (array $plan): bool => in_array($plan['status'] ?? '', ['scheduled', 'in_progress', 'delayed'], true)
                )),
                'completed_output' => array_sum(array_column($plans, 'completed_quantity')),
                'monthly_output' => $monthlyOutput,
                'materials' => $materials,
                'low_stock_materials' => $lowStockMaterials,
                'received_transfers' => $receivedTransfers,
            ];
        }

        if (! $platformAdmin && ! $user->can('view reports') && $user->can('manage material listings')) {
            $homeData['supplierDashboard'] = $this->supplierDashboardData->forUser((int) $user->getKey());
        }

        if (! $platformAdmin && $user->can('view reports')) {
            $ownerId = (int) $user->getKey();
            $plans = $this->productionPlans->forOwner($ownerId);
            $employees = $this->productionPlans->approvedEmployees($ownerId);
            $homeData['totalEmployees'] = count($employees);
            $homeData['activeProductionOrders'] = count(array_filter($plans, fn ($plan) => ($plan['status'] ?? '') === 'in_progress'));
            $homeData['productionSummary'] = [
                'pending' => count(array_filter($plans, fn ($plan) => ($plan['status'] ?? '') === 'scheduled')),
                'in_progress' => $homeData['activeProductionOrders'],
                'completed' => count(array_filter($plans, fn ($plan) => ($plan['status'] ?? '') === 'completed')),
            ];
        }

        if ($platformAdmin) {
            $homeData = array_merge($homeData, $this->reportsAnalytics->getIndexData());
        }

        return view('dashboards.index', $homeData);
    }


    public function showModule(string $roleSlug, string $module): View|RedirectResponse
    {
        if ($module === 'reports' && Str::beforeLast($roleSlug, '--') === 'business-owner') {
            abort(404);
        }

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

        $isEmployeeWagePage = (
            $module === 'employee-wages'
            && request()->user()->account_type === 'employee'
        );

        // Check permission for all other modules.
        abort_unless(
            $isEmployerReportsPreview
            || $isEmployeeWagePage
            || request()->user()->can($moduleConfig['permission']),
            403
        );

        if ($module === 'employee-wages') {
            return redirect()->route('role.employee-wages.index', ['roleSlug' => $roleSlug]);
        }

        // Default view comes from config/dashboard.php.
        $moduleView = $moduleConfig['view'];
        if ($module === 'finished-goods' && Str::beforeLast($roleSlug, '--') === 'business-owner') {
            $moduleView = 'business_owner.finished_goods';
        }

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

        if ($module === 'finished-goods') {
            $viewData['finishedGoods'] = $this->productionPlans->finishedGoodsForOwner((int) request()->user()->getKey());
        }

        if ($module === 'inventory-overview') {
            $viewData['inventoryOverview'] = $this->rawMaterials->inventoryOverviewForOwner((int) request()->user()->getKey());
        }

        if ($module === 'production-tasks') {
            $viewData['plans'] = $this->productionPlans->forEmployee((int) request()->user()->getKey());
        }

        if ($module === 'raw-materials') {
            $employeeId = (int) request()->user()->getKey();
            $viewData['materialPlans'] = $this->productionPlans->materialUsageForEmployee($employeeId);
            $viewData['materialStockBalances'] = $this->rawMaterials->stockBalancesForEmployee($employeeId);
        }

        if ($module === 'daily-reports') {
            $viewData = array_merge($viewData, $this->productionPlans->productionReportData((int) request()->user()->getKey()));
        }

        if ($module === 'employees') {
            $viewData['employees'] = $this->productionPlans->approvedEmployees((int) request()->user()->getKey());
        }

        // Platform Admin data.
        $viewData['platformData'] = match ($module) {
            default => null,
        };

        // Return the selected module view.
        return view($moduleView, $viewData);
    }














    }
