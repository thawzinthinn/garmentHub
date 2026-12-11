@extends('layouts.app')

@section('title', 'Low Stock Alerts')

@section('content')
    <div x-data="lowStockAlertsPage()" class="min-h-screen bg-gray-50 p-4 sm:p-6 lg:p-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium text-purple-600">
                        Business Owner / Business Overview
                    </p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900">Low Stock Alerts</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Monitor materials that need replenishment and avoid production interruptions.
                    </p>
                </div>

                <button type="button" @click="exportAlerts()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3" />
                    </svg>
                    Export Alerts
                </button>
            </div>

            {{-- Alert Notice --}}
            <div class="flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div class="mt-0.5 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-900">Inventory attention required</p>
                    <p class="mt-1 text-sm text-amber-800">
                        Some materials are below their minimum stock levels. Review the alerts and plan replenishment to
                        maintain production.
                    </p>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-purple-100 p-3 text-purple-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700">
                            Active
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Total Alerts</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="alerts.length"></h2>
                    <p class="mt-1 text-xs text-gray-400">Materials requiring attention</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-red-100 p-3 text-red-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M5.5 19h13a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.77 16a2 2 0 001.73 3z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                            Urgent
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Critical Stock</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="criticalCount"></h2>
                    <p class="mt-1 text-xs text-gray-400">Out of stock materials</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-amber-100 p-3 text-amber-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                            Attention
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Low Stock</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="lowStockCount"></h2>
                    <p class="mt-1 text-xs text-gray-400">Below minimum stock level</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-emerald-100 p-3 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.2 0-4 1.12-4 2.5S9.8 13 12 13s4 1.12 4 2.5S14.2 18 12 18m0-10V6m0 14v-2m9-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Estimated
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Replenishment Cost</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="formatCurrency(totalReplenishmentCost)"></h2>
                    <p class="mt-1 text-xs text-gray-400">Estimated cost to reach target stock</p>
                </div>
            </div>

            {{-- Alert List --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 p-5">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Stock Alerts</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Review materials with insufficient stock quantities.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <div class="relative">
                                <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-width="2" d="M20 20l-4-4" />
                                </svg>
                                <input type="text" x-model="search" placeholder="Search materials..."
                                    class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-56">
                            </div>

                            <select x-model="priorityFilter"
                                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                <option value="all">All Priorities</option>
                                <option value="Critical">Critical</option>
                                <option value="Low">Low</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Material</th>
                                <th class="px-5 py-4 font-semibold">Current Stock</th>
                                <th class="px-5 py-4 font-semibold">Minimum Stock</th>
                                <th class="px-5 py-4 font-semibold">Shortage</th>
                                <th class="px-5 py-4 font-semibold">Priority</th>
                                <th class="px-5 py-4 font-semibold">Suggested Order</th>
                                <th class="px-5 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <template x-for="alert in filteredAlerts" :key="alert.id">
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-900" x-text="alert.name"></p>
                                        <p class="mt-1 text-xs text-gray-400"
                                            x-text="alert.code + ' · ' + alert.category"></p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-bold text-gray-900" x-text="alert.quantity"></span>
                                        <span class="text-xs text-gray-500" x-text="alert.unit"></span>
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        <span x-text="alert.minimum"></span>
                                        <span x-text="alert.unit"></span>
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-red-600">
                                        <span x-text="shortage(alert)"></span>
                                        <span x-text="alert.unit"></span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="priorityClass(alert)" x-text="getPriority(alert)"></span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-900">
                                            <span x-text="suggestedQuantity(alert)"></span>
                                            <span class="text-xs font-normal text-gray-500" x-text="alert.unit"></span>
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">To reach target stock</p>
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        <button type="button" @click="viewAlert(alert)"
                                            class="font-semibold text-purple-700 hover:text-purple-900">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="filteredAlerts.length === 0">
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                    No stock alerts found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="divide-y divide-gray-100 md:hidden">
                    <template x-for="alert in filteredAlerts" :key="alert.id">
                        <div class="space-y-4 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900" x-text="alert.name"></p>
                                    <p class="mt-1 text-xs text-gray-400" x-text="alert.code + ' · ' + alert.category">
                                    </p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="priorityClass(alert)"
                                    x-text="getPriority(alert)"></span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400">Current Stock</p>
                                    <p class="mt-1 font-bold text-gray-900">
                                        <span x-text="alert.quantity"></span>
                                        <span x-text="alert.unit"></span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Minimum Stock</p>
                                    <p class="mt-1 font-semibold text-gray-800">
                                        <span x-text="alert.minimum"></span>
                                        <span x-text="alert.unit"></span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Shortage</p>
                                    <p class="mt-1 font-semibold text-red-600">
                                        <span x-text="shortage(alert)"></span>
                                        <span x-text="alert.unit"></span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Suggested Order</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        <span x-text="suggestedQuantity(alert)"></span>
                                        <span x-text="alert.unit"></span>
                                    </p>
                                </div>
                            </div>

                            <button type="button" @click="viewAlert(alert)"
                                class="w-full rounded-lg border border-purple-200 px-3 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50">
                                View Details
                            </button>
                        </div>
                    </template>

                    <div x-show="filteredAlerts.length === 0" class="px-5 py-10 text-center text-sm text-gray-500">
                        No stock alerts found.
                    </div>
                </div>

                <div class="border-t border-gray-200 bg-gray-50 px-5 py-3">
                    <p class="text-xs text-gray-500">
                        Showing <span x-text="filteredAlerts.length"></span>
                        of <span x-text="alerts.length"></span> alerts
                    </p>
                </div>
            </div>

            {{-- Replenishment Guidance --}}
            <div class="rounded-xl border border-purple-100 bg-purple-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="rounded-lg bg-white p-2 text-purple-700 shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-purple-900">Replenishment Guidance</h3>
                        <p class="mt-1 text-sm leading-6 text-purple-800">
                            Suggested order quantities are calculated to bring stock up to the target quantity.
                            Review supplier availability and purchase requirements before placing an order.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Alert Details Modal --}}
        <div x-show="showDetails" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="showDetails = false" @click.self="showDetails = false">
            <div class="w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Stock Alert Details</h3>
                        <p class="mt-1 text-xs text-gray-500">Material replenishment information</p>
                    </div>
                    <button type="button" @click="showDetails = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-6" x-show="selectedAlert">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Material</p>
                        <p class="mt-1 text-lg font-bold text-gray-900" x-text="selectedAlert?.name"></p>
                        <p class="mt-1 text-sm text-gray-500" x-text="selectedAlert?.code"></p>
                    </div>

                    <div class="rounded-lg border border-red-100 bg-red-50 p-4">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-red-800">Current Stock Warning</p>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="selectedAlert ? priorityClass(selectedAlert) : ''"
                                x-text="selectedAlert ? getPriority(selectedAlert) : ''"></span>
                        </div>
                        <p class="mt-2 text-sm text-red-700">
                            Current stock is
                            <strong x-text="selectedAlert?.quantity"></strong>
                            <span x-text="selectedAlert?.unit"></span>.
                            Minimum required stock is
                            <strong x-text="selectedAlert?.minimum"></strong>
                            <span x-text="selectedAlert?.unit"></span>.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Category</span>
                            <span class="font-medium text-gray-800" x-text="selectedAlert?.category"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Shortage Quantity</span>
                            <span class="font-semibold text-red-600"
                                x-text="selectedAlert ? shortage(selectedAlert) + ' ' + selectedAlert.unit : ''"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Suggested Order</span>
                            <span class="font-semibold text-gray-900"
                                x-text="selectedAlert ? suggestedQuantity(selectedAlert) + ' ' + selectedAlert.unit : ''"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Estimated Replenishment Cost</span>
                            <span class="font-semibold text-gray-900"
                                x-text="selectedAlert ? formatCurrency(suggestedQuantity(selectedAlert) * selectedAlert.unitCost) : ''"></span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 text-right">
                    <button type="button" @click="showDetails = false"
                        class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-800">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function lowStockAlertsPage() {
            return {
                search: '',
                priorityFilter: 'all',
                showDetails: false,
                selectedAlert: null,

                // Demo alert data
                alerts: [{
                        id: 1,
                        code: 'MAT-002',
                        name: 'Polyester Thread',
                        category: 'Accessories',
                        quantity: 18,
                        minimum: 30,
                        target: 100,
                        unit: 'Cones',
                        unitCost: 15000,
                    },
                    {
                        id: 2,
                        code: 'MAT-003',
                        name: 'Metal Buttons',
                        category: 'Accessories',
                        quantity: 0,
                        minimum: 50,
                        target: 150,
                        unit: 'Pieces',
                        unitCost: 500,
                    },
                ],

                get criticalCount() {
                    return this.alerts.filter(item => item.quantity === 0).length;
                },

                get lowStockCount() {
                    return this.alerts.filter(item => item.quantity > 0).length;
                },

                get totalReplenishmentCost() {
                    return this.alerts.reduce(
                        (total, item) =>
                        total + (this.suggestedQuantity(item) * item.unitCost),
                        0
                    );
                },

                get filteredAlerts() {
                    return this.alerts.filter(item => {
                        const matchesSearch =
                            item.name.toLowerCase().includes(this.search.toLowerCase()) ||
                            item.code.toLowerCase().includes(this.search.toLowerCase());

                        const matchesPriority =
                            this.priorityFilter === 'all' ||
                            this.getPriority(item) === this.priorityFilter;

                        return matchesSearch && matchesPriority;
                    });
                },

                getPriority(item) {
                    return item.quantity === 0 ? 'Critical' : 'Low';
                },

                priorityClass(item) {
                    return item.quantity === 0 ?
                        'bg-red-100 text-red-700' :
                        'bg-amber-100 text-amber-700';
                },

                shortage(item) {
                    return Math.max(0, item.minimum - item.quantity);
                },

                suggestedQuantity(item) {
                    return Math.max(0, item.target - item.quantity);
                },

                formatCurrency(amount) {
                    return new Intl.NumberFormat('en-US', {
                        maximumFractionDigits: 0,
                    }).format(amount) + ' MMK';
                },

                viewAlert(alert) {
                    this.selectedAlert = alert;
                    this.showDetails = true;
                },

                exportAlerts() {
                    const headers = [
                        'Material Code',
                        'Material Name',
                        'Category',
                        'Current Stock',
                        'Minimum Stock',
                        'Shortage',
                        'Priority',
                        'Suggested Order',
                        'Estimated Cost',
                    ];

                    const rows = this.filteredAlerts.map(item => [
                        item.code,
                        item.name,
                        item.category,
                        item.quantity,
                        item.minimum,
                        this.shortage(item),
                        this.getPriority(item),
                        this.suggestedQuantity(item),
                        this.suggestedQuantity(item) * item.unitCost,
                    ]);

                    const csv = [headers, ...rows]
                        .map(row =>
                            row.map(value =>
                                `"${String(value).replace(/"/g, '""')}"`
                            ).join(',')
                        )
                        .join('\n');

                    const blob = new Blob([csv], {
                        type: 'text/csv;charset=utf-8;',
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'low-stock-alerts.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
@endsection
