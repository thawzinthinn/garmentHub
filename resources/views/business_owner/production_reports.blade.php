@extends('layouts.app')

@section('title', 'Production Reports')

@section('content')
    <div x-data="productionReportsPage()" class="min-h-screen bg-gray-50 p-4 sm:p-6 lg:p-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium text-purple-600">
                        Business Owner / Business Overview
                    </p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900">Production Reports</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Review production performance, output, and order completion.
                    </p>
                </div>

                <button type="button" @click="exportReport()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3" />
                    </svg>
                    Export Report
                </button>
            </div>

            {{-- Report Period --}}
            <div
                class="flex flex-col justify-between gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Report Period</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Select a period to review production performance.
                    </p>
                </div>

                <select x-model="selectedPeriod"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                    <option value="This Month">This Month</option>
                    <option value="Last Month">Last Month</option>
                    <option value="Last 3 Months">Last 3 Months</option>
                    <option value="This Year">This Year</option>
                    <option value="All Time">All Time</option>
                </select>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Orders --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-purple-100 p-3 text-purple-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700">
                            All orders
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Total Production Orders</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="orders.length"></h2>
                    <p class="mt-1 text-xs text-gray-400">Production orders recorded</p>
                </div>

                {{-- Produced Quantity --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-blue-100 p-3 text-blue-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                            Actual output
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Total Produced Quantity</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900">
                        <span x-text="formatNumber(totalProduced)"></span>
                        <span class="text-sm font-medium text-gray-500">pcs</span>
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Units produced across all orders</p>
                </div>

                {{-- Completion Rate --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-emerald-100 p-3 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Performance
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Completion Rate</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900">
                        <span x-text="completionRate"></span>%
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Produced quantity against planned quantity</p>
                </div>

                {{-- Delayed Orders --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-red-100 p-3 text-red-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4m0 4h.01M5.5 19h13a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.77 16a2 2 0 001.73 3z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                            Attention
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-gray-500">Delayed Orders</p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="delayedCount"></h2>
                    <p class="mt-1 text-xs text-gray-400">Orders past their required date</p>
                </div>
            </div>

            {{-- Production Chart and Status --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Monthly Output Chart --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Production Output</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Monthly actual production compared with planned output.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600">
                            <span class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-sm bg-purple-600"></span>
                                Actual
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-sm bg-purple-200"></span>
                                Target
                            </span>
                        </div>
                    </div>

                    {{-- Chart --}}
                    <div class="mt-8">
                        <div class="flex h-64 items-end gap-4 border-b border-l border-gray-200 px-3 sm:gap-8 sm:px-8">

                            <template x-for="month in monthlyOutput" :key="month.month">
                                <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end">

                                    {{-- Values --}}
                                    <div
                                        class="mb-2 flex items-center justify-center gap-2 text-[10px] font-semibold sm:text-xs">
                                        <span class="text-purple-700" x-text="formatNumber(month.actual)"></span>
                                        <span class="text-gray-400">/</span>
                                        <span class="text-gray-500" x-text="formatNumber(month.target)"></span>
                                    </div>

                                    {{-- Bars --}}
                                    <div class="flex h-48 w-full max-w-28 items-end justify-center gap-2">

                                        {{-- Actual bar --}}
                                        <div class="relative flex h-full w-1/2 items-end justify-center">
                                            <div class="w-full rounded-t-md bg-purple-600 transition-all duration-500"
                                                :style="`height: ${barHeight(month.actual)}%`"
                                                :title="'Actual: ' + formatNumber(month.actual)">
                                            </div>
                                        </div>

                                        {{-- Target bar --}}
                                        <div class="relative flex h-full w-1/2 items-end justify-center">
                                            <div class="w-full rounded-t-md bg-purple-200 transition-all duration-500"
                                                :style="`height: ${barHeight(month.target)}%`"
                                                :title="'Target: ' + formatNumber(month.target)">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Month --}}
                                    <p class="mt-3 text-xs font-semibold text-gray-600" x-text="month.month"></p>
                                </div>
                            </template>

                        </div>

                        {{-- Chart Footer --}}
                        <div class="mt-4 flex flex-col justify-between gap-1 text-xs text-gray-400 sm:flex-row">
                            <span>Production quantity (pieces)</span>
                            <span>Demo report data</span>
                        </div>
                    </div>
                </div>

                {{-- Production Status --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="text-base font-bold text-gray-900">Production Status</h2>
                    <p class="mt-1 text-sm text-gray-500">Current order distribution</p>

                    <div class="mt-6 space-y-5">
                        <template x-for="status in statusSummary" :key="status.name">
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full" :class="status.dot"></span>
                                        <span class="text-sm font-medium text-gray-600" x-text="status.name"></span>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900" x-text="status.count"></span>
                                </div>
                                <div class="h-2 rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full transition-all" :class="status.bar"
                                        :style="`width: ${statusPercentage(status.count)}%`"></div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-7 rounded-lg border border-purple-100 bg-purple-50 p-4">
                        <p class="text-sm font-semibold text-purple-900">Production Summary</p>
                        <p class="mt-1 text-xs leading-5 text-purple-700">
                            <span x-text="completedCount"></span> order(s) completed and
                            <span x-text="inProgressCount"></span> order(s) currently in progress.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Production Report Table --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 p-5">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Production Order Report</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Detailed production order performance and completion records.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <div class="relative">
                                <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-width="2" d="M20 20l-4-4" />
                                </svg>
                                <input type="text" x-model="search" placeholder="Search production orders..."
                                    class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-60">
                            </div>

                            <select x-model="statusFilter"
                                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                <option value="all">All Status</option>
                                <option value="Completed">Completed</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Delayed">Delayed</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Production Order</th>
                                <th class="px-5 py-4 font-semibold">Product</th>
                                <th class="px-5 py-4 font-semibold">Planned Qty</th>
                                <th class="px-5 py-4 font-semibold">Produced Qty</th>
                                <th class="px-5 py-4 font-semibold">Completion</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <template x-for="order in filteredOrders" :key="order.id">
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-900" x-text="order.orderNumber"></p>
                                        <p class="mt-1 text-xs text-gray-400" x-text="order.startDate"></p>
                                    </td>

                                    <td class="px-5 py-4 font-medium text-gray-700" x-text="order.product"></td>

                                    <td class="px-5 py-4 text-gray-600">
                                        <span x-text="formatNumber(order.planned)"></span> pcs
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-gray-900">
                                        <span x-text="formatNumber(order.produced)"></span> pcs
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-20 overflow-hidden rounded-full bg-gray-100">
                                                <div class="h-full rounded-full bg-purple-600"
                                                    :style="`width: ${completion(order)}%`"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700"
                                                x-text="completion(order) + '%'"></span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="statusClass(order.status)" x-text="order.status"></span>
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        <button type="button" @click="viewOrder(order)"
                                            class="font-semibold text-purple-700 hover:text-purple-900">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="filteredOrders.length === 0">
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                    No production reports found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="divide-y divide-gray-100 md:hidden">
                    <template x-for="order in filteredOrders" :key="order.id">
                        <div class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900" x-text="order.orderNumber"></p>
                                    <p class="mt-1 text-xs text-gray-400" x-text="order.product"></p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                    :class="statusClass(order.status)" x-text="order.status"></span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs text-gray-400">Planned Quantity</p>
                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="formatNumber(order.planned) + ' pcs'"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Produced Quantity</p>
                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="formatNumber(order.produced) + ' pcs'"></p>
                                </div>
                            </div>

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-gray-500">Completion</span>
                                    <span class="font-semibold text-gray-700" x-text="completion(order) + '%'"></span>
                                </div>
                                <div class="h-2 rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-purple-600" :style="`width: ${completion(order)}%`">
                                    </div>
                                </div>
                            </div>

                            <button type="button" @click="viewOrder(order)"
                                class="w-full rounded-lg border border-purple-200 px-3 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50">
                                View Details
                            </button>
                        </div>
                    </template>

                    <div x-show="filteredOrders.length === 0" class="px-5 py-10 text-center text-sm text-gray-500">
                        No production reports found.
                    </div>
                </div>

                <div class="border-t border-gray-200 bg-gray-50 px-5 py-3">
                    <p class="text-xs text-gray-500">
                        Showing <span x-text="filteredOrders.length"></span>
                        of <span x-text="orders.length"></span> production orders
                    </p>
                </div>
            </div>
        </div>

        {{-- Production Order Details Modal --}}
        <div x-show="showDetails" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="showDetails = false" @click.self="showDetails = false">
            <div class="w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Production Order Details</h3>
                        <p class="mt-1 text-xs text-gray-500">Production performance information</p>
                    </div>
                    <button type="button" @click="showDetails = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-6" x-show="selectedOrder">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Order Number</p>
                        <p class="mt-1 text-lg font-bold text-gray-900" x-text="selectedOrder?.orderNumber"></p>
                        <p class="mt-1 text-sm text-gray-500" x-text="selectedOrder?.product"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">Planned Quantity</p>
                            <p class="mt-1 text-xl font-bold text-gray-900"
                                x-text="formatNumber(selectedOrder?.planned || 0) + ' pcs'"></p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">Produced Quantity</p>
                            <p class="mt-1 text-xl font-bold text-gray-900"
                                x-text="formatNumber(selectedOrder?.produced || 0) + ' pcs'"></p>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-gray-600">Production Completion</span>
                            <span class="font-bold text-purple-700"
                                x-text="selectedOrder ? completion(selectedOrder) + '%' : '0%'"></span>
                        </div>
                        <div class="h-2.5 rounded-full bg-gray-100">
                            <div class="h-2.5 rounded-full bg-purple-600"
                                :style="`width: ${selectedOrder ? completion(selectedOrder) : 0}%`"></div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Start Date</span>
                            <span class="font-medium text-gray-800" x-text="selectedOrder?.startDate"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Required Date</span>
                            <span class="font-medium text-gray-800" x-text="selectedOrder?.dueDate"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Production Status</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="selectedOrder ? statusClass(selectedOrder.status) : ''"
                                x-text="selectedOrder?.status"></span>
                        </div>
                        <div class="border-t border-gray-100 pt-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Notes</p>
                            <p class="mt-2 text-sm leading-6 text-gray-600" x-text="selectedOrder?.notes"></p>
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
        function productionReportsPage() {
            return {
                search: '',
                statusFilter: 'all',
                selectedPeriod: 'This Month',
                showDetails: false,
                selectedOrder: null,

                // Demo production orders
                orders: [{
                        id: 1,
                        orderNumber: 'PRD-2026-001',
                        product: 'Cotton T-Shirt',
                        planned: 1000,
                        produced: 650,
                        status: 'In Progress',
                        startDate: '01 Dec 2026',
                        dueDate: '15 Dec 2026',
                        notes: 'Production is currently in progress. Remaining quantity is 350 pieces.',
                    },
                    {
                        id: 2,
                        orderNumber: 'PRD-2026-002',
                        product: 'Denim Jeans',
                        planned: 800,
                        produced: 800,
                        status: 'Completed',
                        startDate: '01 Dec 2026',
                        dueDate: '08 Dec 2026',
                        notes: 'Production completed. All planned units have been produced.',
                    },
                ],

                // Demo monthly production output
                monthlyOutput: [{
                        month: 'Nov',
                        actual: 720,
                        target: 800
                    },
                    {
                        month: 'Dec',
                        actual: 1450,
                        target: 1800
                    },
                ],

                get totalProduced() {
                    return this.orders.reduce((sum, order) => sum + order.produced, 0);
                },

                get totalPlanned() {
                    return this.orders.reduce((sum, order) => sum + order.planned, 0);
                },

                get completionRate() {
                    if (this.totalPlanned === 0) return 0;

                    return Math.round((this.totalProduced / this.totalPlanned) * 100);
                },

                get completedCount() {
                    return this.orders.filter(order => order.status === 'Completed').length;
                },

                get inProgressCount() {
                    return this.orders.filter(order => order.status === 'In Progress').length;
                },

                get delayedCount() {
                    return this.orders.filter(order => order.status === 'Delayed').length;
                },

                get pendingCount() {
                    return this.orders.filter(order => order.status === 'Pending').length;
                },

                get statusSummary() {
                    return [{
                            name: 'Completed',
                            count: this.completedCount,
                            dot: 'bg-emerald-500',
                            bar: 'bg-emerald-500',
                        },
                        {
                            name: 'In Progress',
                            count: this.inProgressCount,
                            dot: 'bg-blue-500',
                            bar: 'bg-blue-500',
                        },
                        {
                            name: 'Pending',
                            count: this.pendingCount,
                            dot: 'bg-amber-500',
                            bar: 'bg-amber-500',
                        },
                        {
                            name: 'Delayed',
                            count: this.delayedCount,
                            dot: 'bg-red-500',
                            bar: 'bg-red-500',
                        },
                    ];
                },

                get filteredOrders() {
                    return this.orders.filter(order => {
                        const searchText = this.search.toLowerCase();

                        const matchesSearch =
                            order.orderNumber.toLowerCase().includes(searchText) ||
                            order.product.toLowerCase().includes(searchText);

                        const matchesStatus =
                            this.statusFilter === 'all' ||
                            order.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                completion(order) {
                    if (order.planned <= 0) return 0;

                    return Math.min(
                        100,
                        Math.round((order.produced / order.planned) * 100)
                    );
                },

                statusPercentage(count) {
                    if (this.orders.length === 0) return 0;

                    return (count / this.orders.length) * 100;
                },

                statusClass(status) {
                    const classes = {
                        'Completed': 'bg-emerald-100 text-emerald-700',
                        'In Progress': 'bg-blue-100 text-blue-700',
                        'Pending': 'bg-amber-100 text-amber-700',
                        'Delayed': 'bg-red-100 text-red-700',
                    };

                    return classes[status] || 'bg-gray-100 text-gray-700';
                },

                barHeight(value) {
                    const maxValue = Math.max(
                        ...this.monthlyOutput.map(month =>
                            Math.max(month.actual, month.target)
                        ),
                        1
                    );

                    return Math.max(3, (value / maxValue) * 100);
                },

                formatNumber(value) {
                    return new Intl.NumberFormat('en-US').format(value);
                },

                viewOrder(order) {
                    this.selectedOrder = order;
                    this.showDetails = true;
                },

                exportReport() {
                    const headers = [
                        'Production Order',
                        'Product',
                        'Planned Quantity',
                        'Produced Quantity',
                        'Completion Rate',
                        'Status',
                        'Start Date',
                        'Required Date',
                    ];

                    const rows = this.filteredOrders.map(order => [
                        order.orderNumber,
                        order.product,
                        order.planned,
                        order.produced,
                        this.completion(order) + '%',
                        order.status,
                        order.startDate,
                        order.dueDate,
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
                    link.download = 'production-report.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
@endsection
