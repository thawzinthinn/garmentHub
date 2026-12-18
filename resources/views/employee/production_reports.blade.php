@extends('layouts.app')

@section('title', 'Production Reports')

@section('content')
    <div x-data="productionReportsPage()" class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2 text-sm font-medium text-blue-700">
                        <i class="fa-solid fa-chart-line"></i>
                        Production Management
                    </div>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">
                        Production Reports
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Monitor production performance and review completed production records.
                    </p>
                </div>

                <button type="button" @click="exportReport()" :disabled="filteredOrders.length === 0"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-40">
                    <i class="fa-solid fa-download"></i>
                    Export CSV
                </button>
            </div>

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Orders --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                            <x-icon name="clipboard-list" class="h-5 w-5" />
                        </div>

                        <span class="text-xs font-medium text-gray-400">
                            Overall
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        Total Production Orders
                    </p>

                    <p class="mt-1 text-2xl font-bold text-gray-900" x-text="formatNumber(orders.length)"></p>

                    <p class="mt-1 text-xs text-gray-400">
                        Recorded production orders
                    </p>
                </div>

                {{-- Planned Quantity --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                            <x-icon name="layers" class="h-5 w-5" />
                        </div>

                        <span class="text-xs font-medium text-gray-400">
                            Target
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        Planned Quantity
                    </p>

                    <p class="mt-1 text-2xl font-bold text-gray-900" x-text="formatNumber(totalPlanned)"></p>

                    <p class="mt-1 text-xs text-gray-400">
                        Total units planned
                    </p>
                </div>

                {{-- Actual Output --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                            <x-icon name="package-check" class="h-5 w-5" />
                        </div>

                        <span class="text-xs font-medium text-gray-400">
                            Actual
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        Actual Production
                    </p>

                    <p class="mt-1 text-2xl font-bold text-gray-900" x-text="formatNumber(totalProduced)"></p>

                    <p class="mt-1 text-xs text-gray-400">
                        Total units produced
                    </p>
                </div>

                {{-- Completion Rate --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                            <x-icon name="activity" class="h-5 w-5" />
                        </div>

                        <span class="text-xs font-medium text-gray-400">
                            Performance
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-gray-500">
                        Production Completion
                    </p>

                    <p class="mt-1 text-2xl font-bold text-gray-900">
                        <span x-text="completionRate"></span>%
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Actual output against planned output
                    </p>
                </div>
            </div>

            {{-- Production Output Chart --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Production Output
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Compare planned production with actual output.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600">
                        <span class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-sm bg-blue-700"></span>
                            Actual
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-sm bg-blue-200"></span>
                            Planned
                        </span>
                    </div>
                </div>

                {{-- Chart Empty State --}}
                <div x-show="monthlyOutput.length === 0"
                    class="mt-6 flex min-h-64 flex-col items-center justify-center rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm">
                        <i class="fa-solid fa-chart-column text-xl"></i>
                    </div>

                    <p class="mt-4 text-sm font-semibold text-gray-700">
                        No production output available
                    </p>

                    <p class="mt-1 max-w-sm text-xs leading-5 text-gray-400">
                        Monthly production comparisons will appear here when production records are available.
                    </p>
                </div>

                {{-- Chart --}}
                <div x-show="monthlyOutput.length > 0" class="mt-8">
                    <div class="flex h-64 items-end gap-3 border-b border-l border-gray-200 px-2 sm:gap-6 sm:px-6">

                        <template x-for="month in monthlyOutput" :key="month.month">
                            <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end">

                                <div class="mb-2 text-center text-[10px] font-semibold sm:text-xs">
                                    <span class="text-blue-700" x-text="formatNumber(month.actual)"></span>
                                    <span class="text-gray-300">/</span>
                                    <span class="text-gray-500" x-text="formatNumber(month.target)"></span>
                                </div>

                                <div class="flex h-48 w-full max-w-24 items-end justify-center gap-1.5 sm:gap-2">

                                    <div class="flex h-full w-1/2 items-end">
                                        <div class="w-full rounded-t-md bg-blue-700 transition-all duration-300"
                                            :style="`height: ${barHeight(month.actual)}%`"></div>
                                    </div>

                                    <div class="flex h-full w-1/2 items-end">
                                        <div class="w-full rounded-t-md bg-blue-200 transition-all duration-300"
                                            :style="`height: ${barHeight(month.target)}%`"></div>
                                    </div>

                                </div>

                                <p class="mt-3 text-xs font-medium text-gray-500" x-text="month.month"></p>
                            </div>
                        </template>

                    </div>

                    <p class="mt-4 text-xs text-gray-400">
                        Quantities are measured in production units.
                    </p>
                </div>
            </div>

            {{-- Production Records --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- Table Header --}}
                <div class="border-b border-gray-200 p-5 sm:p-6">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                        <div>
                            <h2 class="text-base font-bold text-gray-900">
                                Production Records
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Review production quantities, progress, and order status.
                            </p>
                        </div>

                        {{-- Search and Filter --}}
                        <div class="flex flex-col gap-3 sm:flex-row">

                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-sm text-gray-400"></i>

                                <input type="search" x-model="search" placeholder="Search order or product..."
                                    class="w-full rounded-lg border border-gray-300 py-2.5 pl-9 pr-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">
                            </div>

                            <div class="relative shrink-0">
                                <select x-model="statusFilter"
                                    class="appearance-none rounded-lg border-2 border-slate-500 bg-slate-50 px-3 py-2.5 pr-9 text-sm font-semibold text-slate-900 shadow-sm outline-none focus:border-blue-700 focus:ring-2 focus:ring-blue-200">
                                    <option value="all">All Statuses</option>
                                    <option value="Completed">Completed</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Delayed">Delayed</option>
                                </select>
                                <i aria-hidden="true"
                                    class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-700"></i>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Production Order</th>
                                <th class="px-6 py-4 font-semibold">Product</th>
                                <th class="px-6 py-4 font-semibold">Planned</th>
                                <th class="px-6 py-4 font-semibold">Produced</th>
                                <th class="px-6 py-4 font-semibold">Progress</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Details</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            <template x-for="order in filteredOrders" :key="order.id">
                                <tr class="transition hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="font-semibold text-gray-900" x-text="order.orderNumber || '—'"></p>

                                        <p class="mt-1 text-xs text-gray-400" x-text="order.startDate || '—'"></p>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-700">
                                        <span x-text="order.product || '—'"></span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                        <span x-text="formatNumber(order.planned)"></span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-gray-900">
                                        <span x-text="formatNumber(order.produced)"></span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-20 overflow-hidden rounded-full bg-gray-100">
                                                <div class="h-full rounded-full bg-blue-700"
                                                    :style="`width: ${completion(order)}%`"></div>
                                            </div>

                                            <span class="text-xs font-semibold text-gray-600"
                                                x-text="completion(order) + '%'"></span>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="statusClass(order.status)" x-text="order.status || 'Unknown'"></span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <button type="button" @click="viewOrder(order)"
                                            class="neutral-action rounded-md bg-transparent px-1 py-1 font-semibold text-blue-700 transition hover:bg-transparent hover:text-blue-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                            View Details
                                        </button>
                                    </td>

                                </tr>
                            </template>

                            {{-- Empty State --}}
                            <tr x-show="filteredOrders.length === 0">
                                <td colspan="7" class="px-6 py-14 text-center">

                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <i class="fa-solid fa-folder-open text-xl"></i>
                                    </div>

                                    <p class="mt-4 text-sm font-semibold text-gray-700"
                                        x-text="orders.length === 0 ? 'No production records yet' : 'No matching records found'">
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        <span x-show="orders.length === 0">
                                            Production records will appear here when available.
                                        </span>

                                        <span x-show="orders.length > 0">
                                            Try changing your search or status filter.
                                        </span>
                                    </p>

                                    <button x-show="orders.length > 0" type="button" @click="clearFilters()"
                                        class="mt-3 text-sm font-semibold text-blue-700 hover:text-blue-900">
                                        Clear filters
                                    </button>

                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                {{-- Mobile Records --}}
                <div class="divide-y divide-gray-100 md:hidden">

                    <template x-for="order in filteredOrders" :key="order.id">
                        <div class="space-y-4 p-4">

                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900" x-text="order.orderNumber || '—'"></p>

                                    <p class="mt-1 text-xs text-gray-500" x-text="order.product || '—'"></p>
                                </div>

                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                    :class="statusClass(order.status)" x-text="order.status || 'Unknown'"></span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">

                                <div>
                                    <p class="text-xs text-gray-400">Planned Quantity</p>
                                    <p class="mt-1 font-semibold text-gray-800" x-text="formatNumber(order.planned)"></p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Actual Output</p>
                                    <p class="mt-1 font-semibold text-gray-800" x-text="formatNumber(order.produced)"></p>
                                </div>

                            </div>

                            <div>
                                <div class="mb-2 flex justify-between text-xs">
                                    <span class="text-gray-500">Production Progress</span>

                                    <span class="font-semibold text-gray-700" x-text="completion(order) + '%'"></span>
                                </div>

                                <div class="h-2 rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-blue-700" :style="`width: ${completion(order)}%`">
                                    </div>
                                </div>
                            </div>

                            <button type="button" @click="viewOrder(order)"
                                class="neutral-action w-full rounded-lg border border-blue-200 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                                View Details
                            </button>

                        </div>
                    </template>

                    <div x-show="filteredOrders.length === 0" class="px-5 py-12 text-center">
                        <i class="fa-solid fa-folder-open text-2xl text-gray-300"></i>

                        <p class="mt-3 text-sm font-semibold text-gray-700"
                            x-text="orders.length === 0 ? 'No production records yet' : 'No matching records found'"></p>

                        <p class="mt-1 text-xs text-gray-400">
                            Try changing your search or status filter.
                        </p>

                        <button x-show="orders.length > 0" type="button" @click="clearFilters()"
                            class="mt-3 text-sm font-semibold text-blue-700">
                            Clear filters
                        </button>
                    </div>

                </div>

                {{-- Table Footer --}}
                <div
                    class="flex flex-col justify-between gap-2 border-t border-gray-200 bg-gray-50 px-5 py-3 sm:flex-row sm:items-center">
                    <p class="text-xs text-gray-500">
                        Showing
                        <span class="font-semibold text-gray-700" x-text="filteredOrders.length"></span>
                        of
                        <span class="font-semibold text-gray-700" x-text="orders.length"></span>
                        production records
                    </p>

                    <p class="text-xs text-gray-400">
                        Read-only report
                    </p>
                </div>

            </div>
        </div>

        {{-- Production Details Modal --}}
        <div x-show="showDetails" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/50 p-4"
            @keydown.escape.window="showDetails = false" @click.self="showDetails = false">

            <div class="my-auto w-full max-w-xl overflow-hidden rounded-xl bg-white shadow-xl" @click.stop>

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">

                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Production Details
                        </h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Production order performance and information
                        </p>
                    </div>

                    <button type="button" @click="showDetails = false" aria-label="Close details"
                        class="neutral-action rounded-lg bg-transparent p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-400 focus-visible:ring-offset-2">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>

                </div>

                {{-- Modal Content --}}
                <div x-show="selectedOrder" class="space-y-6 p-6">

                    {{-- Order Information --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                            Production Order
                        </p>

                        <p class="mt-1 text-lg font-bold text-gray-900" x-text="selectedOrder?.orderNumber || '—'"></p>

                        <p class="mt-1 text-sm text-gray-500" x-text="selectedOrder?.product || '—'"></p>
                    </div>

                    {{-- Quantity Information --}}
                    <div class="grid grid-cols-2 gap-3">

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">
                                Planned Quantity
                            </p>

                            <p class="mt-2 text-xl font-bold text-gray-900"
                                x-text="formatNumber(selectedOrder?.planned) + ' pcs'"></p>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs text-gray-500">
                                Actual Output
                            </p>

                            <p class="mt-2 text-xl font-bold text-gray-900"
                                x-text="formatNumber(selectedOrder?.produced) + ' pcs'"></p>
                        </div>

                    </div>

                    {{-- Progress --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-600">
                                Production Completion
                            </p>

                            <p class="text-sm font-bold text-blue-700"
                                x-text="selectedOrder ? completion(selectedOrder) + '%' : '0%'"></p>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-blue-700 transition-all"
                                :style="`width: ${selectedOrder ? completion(selectedOrder) : 0}%`"></div>
                        </div>
                    </div>

                    {{-- Dates and Status --}}
                    <div class="space-y-4 border-t border-gray-100 pt-5">

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm text-gray-500">Start Date</span>

                            <span class="text-sm font-medium text-gray-800"
                                x-text="selectedOrder?.startDate || '—'"></span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm text-gray-500">Required Date</span>

                            <span class="text-sm font-medium text-gray-800" x-text="selectedOrder?.dueDate || '—'"></span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm text-gray-500">Status</span>

                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="selectedOrder ? statusClass(selectedOrder.status) : ''"
                                x-text="selectedOrder?.status || 'Unknown'"></span>
                        </div>

                    </div>

                    {{-- Notes --}}
                    <div class="border-t border-gray-100 pt-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                            Production Notes
                        </p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600"
                            x-text="selectedOrder?.notes || 'No additional notes available.'"></p>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end border-t border-gray-200 bg-gray-50 px-6 py-4">

                    <button type="button" @click="showDetails = false"
                        class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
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

                showDetails: false,
                selectedOrder: null,

                // Laravel data. Empty until real production records are connected.
                orders: @js($productionReports ?? []),
                monthlyOutput: @js($monthlyOutput ?? []),

                get totalPlanned() {
                    return this.orders.reduce(
                        (sum, order) => sum + Number(order.planned || 0),
                        0
                    );
                },

                get totalProduced() {
                    return this.orders.reduce(
                        (sum, order) => sum + Number(order.produced || 0),
                        0
                    );
                },

                get completionRate() {
                    if (this.totalPlanned <= 0) {
                        return 0;
                    }

                    return Math.round(
                        (this.totalProduced / this.totalPlanned) * 100
                    );
                },

                get filteredOrders() {
                    const searchText = this.search.trim().toLowerCase();

                    return this.orders.filter(order => {
                        const matchesSearch =
                            String(order.orderNumber || '')
                            .toLowerCase()
                            .includes(searchText) ||
                            String(order.product || '')
                            .toLowerCase()
                            .includes(searchText);

                        const matchesStatus =
                            this.statusFilter === 'all' ||
                            order.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                completion(order) {
                    const planned = Number(order.planned || 0);
                    const produced = Number(order.produced || 0);

                    if (planned <= 0) {
                        return 0;
                    }

                    return Math.min(
                        100,
                        Math.round((produced / planned) * 100)
                    );
                },

                statusClass(status) {
                    const classes = {
                        'Completed': 'bg-emerald-100 text-emerald-700',
                        'In Progress': 'bg-blue-100 text-blue-700',
                        'Pending': 'bg-amber-100 text-amber-700',
                        'Delayed': 'bg-red-100 text-red-700',
                    };

                    return classes[status] || 'bg-gray-100 text-gray-600';
                },

                barHeight(value) {
                    const maxValue = Math.max(
                        ...this.monthlyOutput.map(month =>
                            Math.max(
                                Number(month.actual || 0),
                                Number(month.target || 0)
                            )
                        ),
                        1
                    );

                    const amount = Number(value || 0);

                    return amount > 0 ?
                        Math.max(2, (amount / maxValue) * 100) :
                        0;
                },

                formatNumber(value) {
                    return new Intl.NumberFormat('en-US').format(
                        Number(value || 0)
                    );
                },

                viewOrder(order) {
                    this.selectedOrder = order;
                    this.showDetails = true;
                },

                clearFilters() {
                    this.search = '';
                    this.statusFilter = 'all';
                },

                exportReport() {
                    if (this.filteredOrders.length === 0) {
                        return;
                    }

                    const headers = [
                        'Production Order',
                        'Product',
                        'Planned Quantity',
                        'Produced Quantity',
                        'Completion Rate',
                        'Status',
                        'Start Date',
                        'Required Date',
                        'Notes',
                    ];

                    const escapeCsv = (value) => {
                        let text = String(value ?? '');

                        // Reduce spreadsheet formula-injection risk.
                        if (/^[=+\-@\t\r]/.test(text)) {
                            text = "'" + text;
                        }

                        return '"' + text.replace(/"/g, '""') + '"';
                    };

                    const rows = this.filteredOrders.map(order => [
                        order.orderNumber || '',
                        order.product || '',
                        order.planned || 0,
                        order.produced || 0,
                        this.completion(order) + '%',
                        order.status || '',
                        order.startDate || '',
                        order.dueDate || '',
                        order.notes || '',
                    ]);

                    const csv = [
                            headers,
                            ...rows,
                        ]
                        .map(row => row.map(escapeCsv).join(','))
                        .join('\r\n');

                    const blob = new Blob(
                        ['\uFEFF' + csv], {
                            type: 'text/csv;charset=utf-8;'
                        }
                    );

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'garmenthub-production-reports.csv';

                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
@endsection
