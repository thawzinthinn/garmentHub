<?php

namespace App\Http\Controllers\Web;

use App\Support\AdminDashboardAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use App\Services\ProductionPlans;
use App\Services\RawMaterials;
use App\Services\ReportsAnalytics;
use App\Services\SupplierDashboardData;
use App\Services\AccessRequests;

class DashboardController
{
    public function __construct(
        private readonly \App\Services\DashboardService $dashboard,
        private readonly ProductionPlans $productionPlans,
        private readonly RawMaterials $rawMaterials,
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
                    'employeeAvailableBusinessOwners' => in_array($employeeAccessStatus, ['rejected', 'removed'], true)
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

        if ($module === 'production-overview') {
            $savedPlans = $this->productionPlans->forOwner((int) request()->user()->getKey());
            $viewData['plans'] = array_map(function (array $plan): array {
                    $status = $plan['progress'] >= 100
                        ? 'Completed'
                        : ($plan['progress'] > 0 ? 'In Progress' : 'Pending');
                    if ($plan['progress'] < 100 && $plan['expected_completion_date'] < now()->toDateString()) {
                        $status = 'Delayed';
                    }

                    return [
                        'id' => $plan['plan_number'],
                        'recordId' => $plan['id'],
                        'product' => $plan['product_name'],
                        'quantity' => $plan['planned_quantity'],
                        'manager' => $plan['employee_name'],
                        'priority' => $plan['priority'],
                        'startDate' => $plan['start_date'],
                        'expectedDate' => $plan['expected_completion_date'],
                        'notes' => $plan['instructions'],
                        'materials' => array_map(fn ($material): array => [
                            'name' => $material['name'] ?? '',
                            'perUnit' => $material['quantity'] ?? 0,
                            'unit' => $material['unit'] ?? '',
                            'required' => (float) ($material['quantity'] ?? 0),
                        ], $plan['materials']),
                        'progress' => $plan['progress'],
                        'completedQuantity' => $plan['completed_quantity'],
                        'status' => $status,
                    ];
                }, $savedPlans);
        }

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
