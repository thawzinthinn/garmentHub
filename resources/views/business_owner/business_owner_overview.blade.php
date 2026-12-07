{{-- =========================================================
     BUSINESS OWNER DASHBOARD OVERVIEW
     This file is included by dashboards/index.blade.php
========================================================= --}}

@php
    // Default dashboard values (until controller data is connected)
    $totalEmployees = $totalEmployees ?? 0;
    $activeProductionOrders = $activeProductionOrders ?? 0;
    $pendingPurchaseOrders = $pendingPurchaseOrders ?? 0;
    $pendingPayments = $pendingPayments ?? 0;
    $totalSales = $totalSales ?? 0;
    $totalExpenses = $totalExpenses ?? 0;
    $totalCustomers = $totalCustomers ?? 0;
    $pendingAccessRequests = $pendingAccessRequests ?? 0;

    $currency = $currency ?? 'MMK';

    $recentActivities = $recentActivities ?? collect();

    $productionSummary = $productionSummary ?? [
        'pending' => 0,
        'in_progress' => 0,
        'completed' => 0,
    ];

    $procurementSummary = $procurementSummary ?? [
        'open_rfqs' => 0,
        'quotations' => 0,
        'pending_orders' => 0,
        'shipments_in_transit' => 0,
    ];

    $salesChartLabels = is_array($salesChartLabels ?? null) ? $salesChartLabels : [];

    $salesChartData = is_array($salesChartData ?? null) ? $salesChartData : [];

    $expenseChartData = is_array($expenseChartData ?? null) ? $expenseChartData : [];

    $maxSalesValue = max($salesChartData ?: [1]);
    $maxSalesValue = max(1, $maxSalesValue);

    $maxProduction = max(
        1,
        (int) ($productionSummary['pending'] ?? 0) +
            (int) ($productionSummary['in_progress'] ?? 0) +
            (int) ($productionSummary['completed'] ?? 0),
    );
@endphp

<div class="space-y-6">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-medium text-violet-600">
                BUSINESS WORKSPACE
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                Dashboard Overview
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor your business performance and daily operations.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            <div
                class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-600 shadow-sm">
                <x-icon name="calendar-days" class="h-4 w-4 text-violet-600" />
                <span>{{ now()->format('d M Y') }}</span>
            </div>

            <a href="{{ url('/business-owner/reports') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-800">
                <x-icon name="chart-no-axes-combined" class="h-4 w-4" />
                View Reports
            </a>

        </div>
    </div>


    {{-- =====================================================
         KPI SUMMARY CARDS
    ====================================================== --}}

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Employees --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Employees
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ number_format($totalEmployees) }}
                    </h2>
                </div>

                <div class="rounded-xl bg-violet-50 p-3">
                    <x-icon name="users" class="h-6 w-6 text-violet-700" />
                </div>
            </div>

            <a href="{{ url('/business-owner/employees') }}"
                class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                View employees
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>


        {{-- Active Production Orders --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Active Production
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ number_format($activeProductionOrders) }}
                    </h2>
                </div>

                <div class="rounded-xl bg-blue-50 p-3">
                    <x-icon name="factory" class="h-6 w-6 text-blue-700" />
                </div>
            </div>

            <a href="{{ url('/business-owner/task-assignments') }}"
                class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                View operations
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>


        {{-- Pending Purchase Orders --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Pending Purchase Orders
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ number_format($pendingPurchaseOrders) }}
                    </h2>
                </div>

                <div class="rounded-xl bg-amber-50 p-3">
                    <x-icon name="shopping-cart" class="h-6 w-6 text-amber-700" />
                </div>
            </div>

            <a href="{{ url('/business-owner/purchase-orders') }}"
                class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                View purchase orders
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>


        {{-- Pending Payments --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Pending Payments
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ number_format($pendingPayments) }}
                    </h2>
                </div>

                <div class="rounded-xl bg-rose-50 p-3">
                    <x-icon name="wallet" class="h-6 w-6 text-rose-700" />
                </div>
            </div>

            <a href="{{ url('/business-owner/supplier-payment-requests') }}"
                class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                Review payments
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>

    </div>


    {{-- =====================================================
         SALES PERFORMANCE AND BUSINESS SUMMARY
    ====================================================== --}}

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Sales Performance --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Sales Performance
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Overview of your business sales.
                    </p>
                </div>

                <a href="{{ url('/business-owner/sales') }}"
                    class="text-sm font-semibold text-violet-700 hover:text-violet-900">
                    View sales →
                </a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Total Sales
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $currency }} {{ number_format((float) $totalSales, 2) }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Total Expenses
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $currency }} {{ number_format((float) $totalExpenses, 2) }}
                    </p>
                </div>

            </div>

            <div class="mt-7">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">
                        Sales Overview
                    </h3>

                    <span class="text-xs text-slate-400">
                        {{ count($salesChartData) }} periods
                    </span>
                </div>

                @if (count($salesChartData) > 0)

                    <div class="flex h-44 items-end gap-3 border-b border-slate-200 pb-2">
                        @foreach ($salesChartData as $index => $amount)
                            @php
                                $barHeight = max(6, ((float) $amount / $maxSalesValue) * 100);
                            @endphp

                            <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                <div class="w-full rounded-t-lg bg-violet-600 transition hover:bg-violet-700"
                                    style="height: {{ $barHeight }}%">
                                </div>

                                <span class="w-full truncate text-center text-xs text-slate-500">
                                    {{ $salesChartLabels[$index] ?? 'Period ' . ($index + 1) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex h-44 flex-col items-center justify-center rounded-xl bg-slate-50 text-center">
                        <x-icon name="chart-column" class="h-9 w-9 text-slate-300" />

                        <p class="mt-3 text-sm font-medium text-slate-600">
                            No sales data available yet
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Sales performance will appear here when records are available.
                        </p>
                    </div>

                @endif
            </div>

        </div>


        {{-- Business Summary --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-slate-900">
                Business Summary
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Important business figures.
            </p>

            <div class="mt-6 space-y-5">

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-violet-50 p-2">
                            <x-icon name="users" class="h-5 w-5 text-violet-700" />
                        </div>

                        <span class="text-sm text-slate-600">
                            Employees
                        </span>
                    </div>

                    <span class="font-bold text-slate-900">
                        {{ number_format($totalEmployees) }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-blue-50 p-2">
                            <x-icon name="user-round" class="h-5 w-5 text-blue-700" />
                        </div>

                        <span class="text-sm text-slate-600">
                            Customers
                        </span>
                    </div>

                    <span class="font-bold text-slate-900">
                        {{ number_format($totalCustomers) }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-amber-50 p-2">
                            <x-icon name="user-plus" class="h-5 w-5 text-amber-700" />
                        </div>

                        <span class="text-sm text-slate-600">
                            Access Requests
                        </span>
                    </div>

                    <span class="font-bold text-slate-900">
                        {{ number_format($pendingAccessRequests) }}
                    </span>
                </div>

            </div>

            <a href="{{ url('/business-owner/access-requests') }}"
                class="mt-7 flex w-full items-center justify-center gap-2 rounded-xl border border-violet-200 px-4 py-3 text-sm font-semibold text-violet-700 transition hover:bg-violet-50">
                Manage Access Requests
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>

        </div>

    </div>


    {{-- =====================================================
         PRODUCTION AND PROCUREMENT OVERVIEW
    ====================================================== --}}

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Production Overview --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Production Overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Current production status.
                    </p>
                </div>

                <div class="rounded-xl bg-violet-50 p-3">
                    <x-icon name="factory" class="h-6 w-6 text-violet-700" />
                </div>
            </div>

            @php
                $productionStatuses = [
                    [
                        'label' => 'Pending',
                        'key' => 'pending',
                        'color' => 'bg-amber-500',
                    ],
                    [
                        'label' => 'In Progress',
                        'key' => 'in_progress',
                        'color' => 'bg-blue-500',
                    ],
                    [
                        'label' => 'Completed',
                        'key' => 'completed',
                        'color' => 'bg-emerald-500',
                    ],
                ];
            @endphp

            <div class="mt-7 space-y-6">

                @foreach ($productionStatuses as $status)
                    @php
                        $statusCount = (int) ($productionSummary[$status['key']] ?? 0);

                        $statusPercentage = $maxProduction > 0 ? ($statusCount / $maxProduction) * 100 : 0;
                    @endphp

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-600">
                                {{ $status['label'] }}
                            </span>

                            <span class="text-sm font-bold text-slate-900">
                                {{ number_format($statusCount) }}
                            </span>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="{{ $status['color'] }} h-full rounded-full"
                                style="width: {{ $statusPercentage }}%">
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <a href="{{ url('/business-owner/task-assignments') }}"
                class="mt-7 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                Manage production tasks
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>

        </div>


        {{-- Procurement Overview --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Procurement Overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Supplier and purchasing activities.
                    </p>
                </div>

                <div class="rounded-xl bg-amber-50 p-3">
                    <x-icon name="package" class="h-6 w-6 text-amber-700" />
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Open RFQs
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ number_format($procurementSummary['open_rfqs'] ?? 0) }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Quotations
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ number_format($procurementSummary['quotations'] ?? 0) }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Pending Orders
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ number_format($procurementSummary['pending_orders'] ?? 0) }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Shipments in Transit
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ number_format($procurementSummary['shipments_in_transit'] ?? 0) }}
                    </p>
                </div>

            </div>

            <a href="{{ url('/business-owner/rfqs') }}"
                class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-violet-700 hover:text-violet-900">
                Manage procurement
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>

        </div>

    </div>


    {{-- =====================================================
         QUICK ACTIONS
    ====================================================== --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div>
            <h2 class="text-lg font-bold text-slate-900">
                Quick Actions
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Access frequently used business operations.
            </p>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            <a href="{{ url('/business-owner/rfqs') }}"
                class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-300 hover:bg-violet-50">
                <div class="rounded-lg bg-violet-100 p-2.5">
                    <x-icon name="file-text" class="h-5 w-5 text-violet-700" />
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-800">Create RFQ</p>
                    <p class="text-xs text-slate-500">Request quotations</p>
                </div>
            </a>

            <a href="{{ url('/business-owner/employees') }}"
                class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-300 hover:bg-violet-50">
                <div class="rounded-lg bg-blue-100 p-2.5">
                    <x-icon name="users" class="h-5 w-5 text-blue-700" />
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-800">Employees</p>
                    <p class="text-xs text-slate-500">Manage your team</p>
                </div>
            </a>

            <a href="{{ url('/business-owner/task-assignments') }}"
                class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-300 hover:bg-violet-50">
                <div class="rounded-lg bg-emerald-100 p-2.5">
                    <x-icon name="clipboard-list" class="h-5 w-5 text-emerald-700" />
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-800">Assign Tasks</p>
                    <p class="text-xs text-slate-500">Manage production work</p>
                </div>
            </a>

            <a href="{{ url('/business-owner/reports') }}"
                class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-300 hover:bg-violet-50">
                <div class="rounded-lg bg-amber-100 p-2.5">
                    <x-icon name="chart-column" class="h-5 w-5 text-amber-700" />
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-800">Reports</p>
                    <p class="text-xs text-slate-500">View business reports</p>
                </div>
            </a>

        </div>

    </div>


    {{-- =====================================================
         RECENT ACTIVITIES
    ====================================================== --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Recent Activities
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Latest updates from your business workspace.
                </p>
            </div>
        </div>

        <div class="mt-5">

            @if ($recentActivities->isNotEmpty())

                <div class="divide-y divide-slate-100">

                    @foreach ($recentActivities as $activity)
                        <div class="flex items-start gap-3 py-4">

                            <div class="rounded-full bg-violet-50 p-2">
                                <x-icon name="activity" class="h-4 w-4 text-violet-700" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ data_get($activity, 'description', 'Business activity') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ data_get($activity, 'created_at')
                                        ? \Carbon\Carbon::parse(data_get($activity, 'created_at'))->diffForHumans()
                                        : '' }}
                                </p>
                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl bg-slate-50 px-4 py-10 text-center">
                    <div class="rounded-full bg-white p-4 shadow-sm">
                        <x-icon name="activity" class="h-7 w-7 text-slate-400" />
                    </div>

                    <h3 class="mt-4 text-sm font-semibold text-slate-700">
                        No recent activities
                    </h3>

                    <p class="mt-1 max-w-sm text-sm text-slate-500">
                        Business activities and updates will appear here when available.
                    </p>
                </div>

            @endif

        </div>

    </div>

</div>
