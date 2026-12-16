@php
    $totalEmployees = $totalEmployees ?? 0;
    $activeProductionOrders = $activeProductionOrders ?? 0;
    $pendingPurchaseOrders = $pendingPurchaseOrders ?? 0;
    $pendingPayments = $pendingPayments ?? 0;
    $currency = $currency ?? 'MMK';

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

    $productionChart = [
        ['Pending', (int) ($productionSummary['pending'] ?? 0), 'amber'],
        ['In Progress', (int) ($productionSummary['in_progress'] ?? 0), 'blue'],
        ['Completed', (int) ($productionSummary['completed'] ?? 0), 'emerald'],
    ];

    $maxProduction = max(1, ...array_column($productionChart, 1));

    $stats = [
        [
            'label' => 'Total Employees',
            'value' => $totalEmployees,
            'icon' => 'users',
            'color' => 'violet',
            'link' => url('/business-owner/employees'),
            'description' => 'Registered team members',
        ],
        [
            'label' => 'Active Production',
            'value' => $activeProductionOrders,
            'icon' => 'factory',
            'color' => 'blue',
            'link' => url('/business-owner/task-assignments'),
            'description' => 'Ongoing production orders',
        ],
        [
            'label' => 'Pending Orders',
            'value' => $pendingPurchaseOrders,
            'icon' => 'shopping-cart',
            'color' => 'amber',
            'link' => route('purchase-orders.index'),
            'description' => 'Orders awaiting processing',
        ],
        [
            'label' => 'Pending Payments',
            'value' => $pendingPayments,
            'icon' => 'wallet',
            'color' => 'rose',
            'link' => url('/business-owner/supplier-payment-requests'),
            'description' => 'Payments requiring attention',
        ],
    ];

    $colorClasses = [
        'violet' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'hover' => 'group-hover:bg-violet-600'],
        'blue' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'hover' => 'group-hover:bg-blue-600'],
        'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'hover' => 'group-hover:bg-amber-500'],
        'rose' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'hover' => 'group-hover:bg-rose-600'],
    ];

    $barColors = [
        'amber' => 'bg-amber-400',
        'blue' => 'bg-blue-500',
        'emerald' => 'bg-emerald-500',
    ];

    $procurementColors = [
        'violet' => 'bg-violet-50 text-violet-600',
        'blue' => 'bg-blue-50 text-blue-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'emerald' => 'bg-emerald-50 text-emerald-600',
    ];
@endphp

<div class="min-h-screen space-y-7 bg-slate-50/70">

    {{-- Welcome Header --}}
    <section
        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-950 via-violet-900 to-indigo-900 px-6 py-8 text-white shadow-lg shadow-violet-200/40 sm:px-9">

        <div class="pointer-events-none absolute -right-12 -top-24 h-72 w-72 rounded-full bg-violet-400/10 blur-3xl">
        </div>
        <div class="pointer-events-none absolute bottom-0 right-1/4 h-40 w-40 rounded-full bg-indigo-400/10 blur-3xl">
        </div>

        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            <div>
                <div
                    class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-violet-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Business Dashboard
                </div>

                <p class="text-sm font-medium text-violet-200">
                    {{ now()->format('l, d F Y') }}
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                    Business Overview
                </h1>

                <p class="mt-2 max-w-lg text-sm text-violet-200">
                    Welcome back! Here's what's happening with your business today.
                </p>
            </div>

            <a href="{{ url('/business-owner/reports') }}"
                class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-white px-5 py-3 text-sm font-semibold text-violet-900 shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-violet-50 sm:self-center">

                <x-icon name="chart-column" class="h-4 w-4" />
                View Reports
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>

        </div>
    </section>


    {{-- Business Statistics --}}
    <section>

        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-800">Business Statistics</h2>
            <p class="mt-1 text-sm text-slate-500">
                A quick look at your business performance.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ($stats as $stat)
                @php
                    $colors = $colorClasses[$stat['color']];
                @endphp

                <a href="{{ $stat['link'] }}"
                    class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-100/50">

                    <div class="flex items-center justify-between">

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl {{ $colors['bg'] }} transition {{ $colors['hover'] }}">
                            <x-icon name="{{ $stat['icon'] }}"
                                class="h-6 w-6 {{ $colors['text'] }} transition group-hover:text-white" />
                        </div>

                        <x-icon name="arrow-up-right"
                            class="h-5 w-5 text-slate-300 transition group-hover:text-violet-600" />

                    </div>

                    <p class="mt-5 text-sm font-medium text-slate-500">
                        {{ $stat['label'] }}
                    </p>

                    <h3 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                        {{ number_format($stat['value']) }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        {{ $stat['description'] }}
                    </p>

                </a>
            @endforeach

        </div>
    </section>


    {{-- Analytics --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- Production Overview --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm xl:col-span-2">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Production Overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Production orders by current status.
                    </p>
                </div>

                <span
                    class="flex items-center gap-2 rounded-lg bg-violet-50 px-3 py-2 text-xs font-semibold text-violet-700">
                    <x-icon name="chart-line" class="h-4 w-4" />
                    Production Analytics
                </span>

            </div>

            <div class="mt-7 space-y-6">

                @foreach ($productionChart as [$label, $value, $color])
                    @php
                        $percentage = ($value / $maxProduction) * 100;
                    @endphp

                    <div>

                        <div class="mb-2 flex items-center justify-between">

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full {{ $barColors[$color] }}"></span>

                                <span class="text-sm font-medium text-slate-600">
                                    {{ $label }}
                                </span>
                            </div>

                            <span class="text-sm font-bold text-slate-800">
                                {{ number_format($value) }}
                            </span>

                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $barColors[$color] }} transition-all duration-700"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="mt-8 border-t border-slate-100 pt-5">

                <a href="{{ url('/business-owner/task-assignments') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 transition hover:gap-3 hover:text-violet-900">

                    Manage Production
                    <x-icon name="arrow-right" class="h-4 w-4" />

                </a>

            </div>

        </div>


        {{-- Procurement Summary --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">

            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Procurement
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Current procurement activities.
                </p>
            </div>

            <div class="mt-6 space-y-3">

                @foreach ([['Open RFQs', $procurementSummary['open_rfqs'] ?? 0, 'file-search', 'violet'], ['Quotations', $procurementSummary['quotations'] ?? 0, 'file-text', 'blue'], ['Pending Orders', $procurementSummary['pending_orders'] ?? 0, 'shopping-bag', 'amber'], ['Shipments In Transit', $procurementSummary['shipments_in_transit'] ?? 0, 'truck', 'emerald']] as [$label, $value, $icon, $color])
                    <div
                        class="flex items-center justify-between rounded-xl border border-slate-100 p-3 transition hover:border-violet-200 hover:bg-violet-50/30">

                        <div class="flex items-center gap-3">

                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-lg {{ $procurementColors[$color] }}">
                                <x-icon name="{{ $icon }}" class="h-5 w-5" />
                            </div>

                            <span class="text-sm font-medium text-slate-600">
                                {{ $label }}
                            </span>

                        </div>

                        <span class="text-lg font-bold text-slate-800">
                            {{ number_format($value) }}
                        </span>

                    </div>
                @endforeach

            </div>

        </div>

    </section>

</div>
