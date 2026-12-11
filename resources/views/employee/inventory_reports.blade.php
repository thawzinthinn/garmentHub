@extends('layouts.app')

@section('title', 'Inventory Reports')

@section('content')
    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8" x-data="inventoryReportsPage()">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Inventory Reports</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Monitor material availability, current stock levels, and inventory movements.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <select x-model="selectedPeriod"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:ring-purple-500">
                    <option value="this-month">This Month</option>
                    <option value="last-month">Last Month</option>
                    <option value="this-year">This Year</option>
                </select>

                <button type="button" @click="exportCSV()"
                    class="inline-flex items-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-purple-800">
                    <x-icon name="download" class="h-4 w-4" />
                    Export Report
                </button>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Materials --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Materials</p>
                    <div class="rounded-lg bg-purple-100 p-2.5">
                        <x-icon name="package" class="h-5 w-5 text-purple-700" />
                    </div>
                </div>

                <h2 class="mt-4 text-2xl font-bold text-gray-900" x-text="formatNumber(summary.totalMaterials)"></h2>

                <p class="mt-1 text-xs text-gray-500">Materials in inventory</p>
            </div>

            {{-- Total Stock Quantity --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Stock Quantity</p>
                    <div class="rounded-lg bg-blue-100 p-2.5">
                        <x-icon name="layers" class="h-5 w-5 text-blue-700" />
                    </div>
                </div>

                <h2 class="mt-4 text-2xl font-bold text-gray-900" x-text="formatNumber(summary.totalQuantity)"></h2>

                <p class="mt-1 text-xs text-gray-500">Units currently available</p>
            </div>

            {{-- Low Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Low Stock Materials</p>
                    <div class="rounded-lg bg-amber-100 p-2.5">
                        <x-icon name="alert-triangle" class="h-5 w-5 text-amber-700" />
                    </div>
                </div>

                <h2 class="mt-4 text-2xl font-bold text-amber-600" x-text="formatNumber(summary.lowStock)"></h2>

                <p class="mt-1 text-xs text-gray-500">Materials requiring attention</p>
            </div>

            {{-- Out of Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Out of Stock</p>
                    <div class="rounded-lg bg-red-100 p-2.5">
                        <x-icon name="package-x" class="h-5 w-5 text-red-700" />
                    </div>
                </div>

                <h2 class="mt-4 text-2xl font-bold text-red-600" x-text="formatNumber(summary.outOfStock)"></h2>

                <p class="mt-1 text-xs text-gray-500">Materials unavailable</p>
            </div>

        </div>

        {{-- Charts --}}
        <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">

            {{-- Stock Movement Chart --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">Stock Movement</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Monthly stock received and stock issued.
                    </p>
                </div>

                <div class="mb-4 flex flex-wrap gap-5 text-xs text-gray-600">
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-sm bg-purple-600"></span>
                        Stock Received
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-sm bg-purple-200"></span>
                        Stock Issued
                    </div>
                </div>

                {{-- Chart --}}
                <div x-show="monthlyMovement.length > 0" x-cloak>
                    <div class="relative">
                        <div class="absolute inset-0 flex flex-col justify-between pb-8">
                            <template x-for="line in 4" :key="line">
                                <div class="border-t border-dashed border-gray-200"></div>
                            </template>
                        </div>

                        <div class="relative flex h-64 items-end justify-around gap-3 border-b border-gray-200 px-2">
                            <template x-for="item in monthlyMovement" :key="item.month">
                                <div class="flex h-full flex-1 flex-col items-center justify-end">
                                    <div class="flex h-48 w-full max-w-24 items-end justify-center gap-2">

                                        {{-- Stock Received --}}
                                        <div class="flex h-full w-1/2 items-end justify-center">
                                            <div class="w-full max-w-10 rounded-t-md bg-purple-600 transition-all"
                                                :style="`height: ${barHeight(item.received)}%`"
                                                :title="`Received: ${formatNumber(item.received)}`">
                                            </div>
                                        </div>

                                        {{-- Stock Issued --}}
                                        <div class="flex h-full w-1/2 items-end justify-center">
                                            <div class="w-full max-w-10 rounded-t-md bg-purple-200 transition-all"
                                                :style="`height: ${barHeight(item.issued)}%`"
                                                :title="`Issued: ${formatNumber(item.issued)}`">
                                            </div>
                                        </div>

                                    </div>

                                    <span class="mt-3 text-xs font-medium text-gray-500" x-text="item.month"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Empty Chart State --}}
                <div x-show="monthlyMovement.length === 0"
                    class="flex h-64 flex-col items-center justify-center text-center" x-cloak>

                    <div class="rounded-full bg-gray-100 p-4">
                        <x-icon name="chart-no-axes-column-increasing" class="h-7 w-7 text-gray-400" />
                    </div>

                    <p class="mt-3 text-sm font-medium text-gray-600">
                        No stock movement data available.
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Stock movement information will appear here.
                    </p>
                </div>

                <p class="mt-3 text-center text-xs text-gray-400">
                    Quantity (units)
                </p>
            </div>

            {{-- Inventory Status --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">Inventory Status</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Overview of current material availability.
                    </p>
                </div>

                <div class="space-y-6">
                    <template x-for="item in statusBreakdown" :key="item.status">
                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" :class="item.color"></span>
                                    <span class="text-sm font-medium text-gray-700" x-text="item.status"></span>
                                </div>

                                <span class="text-sm font-semibold text-gray-900"
                                    x-text="`${item.count} (${item.percentage}%)`"></span>
                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full transition-all" :class="item.color"
                                    :style="`width: ${item.percentage}%`">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Inventory Information --}}
                <div class="mt-8 rounded-lg bg-purple-50 p-4">
                    <div class="flex items-start gap-3">
                        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-purple-700" />

                        <p class="text-sm text-purple-800">
                            Review low-stock materials regularly to avoid interruptions
                            in production. Inventory information is displayed for monitoring only.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Inventory Details Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Inventory Details</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Review material quantities and stock availability.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        {{-- Search --}}
                        <div class="relative">
                            <x-icon name="search"
                                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />

                            <input type="text" x-model="search" placeholder="Search materials..."
                                class="w-full rounded-lg border border-gray-300 py-2.5 pl-9 pr-4 text-sm focus:border-purple-500 focus:ring-purple-500 sm:w-64">
                        </div>

                        {{-- Status Filter --}}
                        <select x-model="statusFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:ring-purple-500">
                            <option value="All">All Status</option>
                            <option value="In Stock">In Stock</option>
                            <option value="Low Stock">Low Stock</option>
                            <option value="Out of Stock">Out of Stock</option>
                        </select>

                    </div>
                </div>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Material</th>
                            <th class="px-6 py-4 font-semibold">Category</th>
                            <th class="px-6 py-4 font-semibold">Current Stock</th>
                            <th class="px-6 py-4 font-semibold">Reorder Level</th>
                            <th class="px-6 py-4 font-semibold">Stock Status</th>
                            <th class="px-6 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <template x-for="item in filteredItems()" :key="item.id">
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4">
                                    <p class="font-medium text-gray-900" x-text="item.name"></p>
                                    <p class="mt-1 text-xs text-gray-500" x-text="item.code"></p>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600" x-text="item.category"></td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-semibold text-gray-900"
                                        x-text="`${formatNumber(item.currentStock)} ${item.unit}`"></span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600"
                                    x-text="`${formatNumber(item.reorderLevel)} ${item.unit}`"></td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium"
                                        :class="statusClass(item.status)" x-text="item.status"></span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <button type="button" @click="openDetails(item)"
                                        class="font-medium text-purple-700 hover:text-purple-900">
                                        View Details
                                    </button>
                                </td>

                            </tr>
                        </template>

                        {{-- Empty State --}}
                        <tr x-show="filteredItems().length === 0">
                            <td colspan="6" class="px-6 py-10 text-center">
                                <div class="flex flex-col items-center">
                                    <x-icon name="package-search" class="h-9 w-9 text-gray-300" />

                                    <p class="mt-3 text-sm font-medium text-gray-600">
                                        No inventory records found.
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Inventory records will appear here when available.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="divide-y divide-gray-100 md:hidden">
                <template x-for="item in filteredItems()" :key="item.id">
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-gray-900" x-text="item.name"></h3>
                                <p class="mt-1 text-xs text-gray-500" x-text="`${item.code} · ${item.category}`"></p>
                            </div>

                            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-medium"
                                :class="statusClass(item.status)" x-text="item.status"></span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-500">Current Stock</p>
                                <p class="mt-1 font-semibold text-gray-900"
                                    x-text="`${formatNumber(item.currentStock)} ${item.unit}`"></p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Reorder Level</p>
                                <p class="mt-1 font-semibold text-gray-900"
                                    x-text="`${formatNumber(item.reorderLevel)} ${item.unit}`"></p>
                            </div>
                        </div>

                        <button type="button" @click="openDetails(item)"
                            class="mt-4 text-sm font-medium text-purple-700 hover:text-purple-900">
                            View Details
                        </button>
                    </div>
                </template>

                {{-- Mobile Empty State --}}
                <div x-show="filteredItems().length === 0" class="px-4 py-10 text-center" x-cloak>

                    <x-icon name="package-search" class="mx-auto h-9 w-9 text-gray-300" />

                    <p class="mt-3 text-sm font-medium text-gray-600">
                        No inventory records found.
                    </p>
                </div>
            </div>

            {{-- Table Footer --}}
            <div class="border-t border-gray-200 px-5 py-4">
                <p class="text-xs text-gray-500">
                    Showing
                    <span x-text="filteredItems().length"></span>
                    of
                    <span x-text="items.length"></span>
                    materials
                </p>
            </div>

        </div>

        {{-- Material Details Modal --}}
        <div x-show="showDetails" x-cloak x-transition.opacity @keydown.escape.window="showDetails = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">

            <div @click.outside="showDetails = false" x-transition class="w-full max-w-lg rounded-xl bg-white shadow-xl">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Material Details</h2>

                    <button type="button" @click="showDetails = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Modal Content --}}
                <div class="space-y-4 p-6" x-show="selectedItem">
                    <div>
                        <p class="text-xs text-gray-500">Material Name</p>
                        <p class="mt-1 font-semibold text-gray-900" x-text="selectedItem?.name"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Material Code</p>
                            <p class="mt-1 text-sm font-medium text-gray-900" x-text="selectedItem?.code"></p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Category</p>
                            <p class="mt-1 text-sm font-medium text-gray-900" x-text="selectedItem?.category"></p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Current Stock</p>
                            <p class="mt-1 text-sm font-medium text-gray-900"
                                x-text="`${formatNumber(selectedItem?.currentStock ?? 0)} ${selectedItem?.unit ?? ''}`">
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Reorder Level</p>
                            <p class="mt-1 text-sm font-medium text-gray-900"
                                x-text="`${formatNumber(selectedItem?.reorderLevel ?? 0)} ${selectedItem?.unit ?? ''}`">
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Stock Status</p>
                        <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-medium"
                            :class="statusClass(selectedItem?.status)" x-text="selectedItem?.status"></span>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-600"
                            x-text="selectedItem?.notes || 'No additional information available.'"></p>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end border-t border-gray-200 px-6 py-4">
                    <button type="button" @click="showDetails = false"
                        class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-purple-800">
                        Close
                    </button>
                </div>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function inventoryReportsPage() {
            return {
                selectedPeriod: 'this-month',
                search: '',
                statusFilter: 'All',
                showDetails: false,
                selectedItem: null,

                // Real inventory records will be loaded from Laravel later.
                items: [],

                // Real stock movement data will be loaded from Laravel later.
                monthlyMovement: [],

                // Summary calculations
                get summary() {
                    return {
                        totalMaterials: this.items.length,

                        totalQuantity: this.items.reduce(
                            (sum, item) => sum + Number(item.currentStock || 0),
                            0
                        ),

                        lowStock: this.items.filter(
                            item => item.status === 'Low Stock'
                        ).length,

                        outOfStock: this.items.filter(
                            item => item.status === 'Out of Stock'
                        ).length
                    };
                },

                // Inventory status breakdown
                get statusBreakdown() {
                    const total = this.items.length || 1;

                    return [{
                            status: 'In Stock',
                            count: this.items.filter(
                                item => item.status === 'In Stock'
                            ).length,
                            color: 'bg-purple-600'
                        },
                        {
                            status: 'Low Stock',
                            count: this.items.filter(
                                item => item.status === 'Low Stock'
                            ).length,
                            color: 'bg-amber-500'
                        },
                        {
                            status: 'Out of Stock',
                            count: this.items.filter(
                                item => item.status === 'Out of Stock'
                            ).length,
                            color: 'bg-red-500'
                        }
                    ].map(item => ({
                        ...item,
                        percentage: Math.round((item.count / total) * 100)
                    }));
                },

                // Search and status filtering
                filteredItems() {
                    return this.items.filter(item => {
                        const keyword = this.search.toLowerCase();

                        const matchesSearch =
                            (item.name || '').toLowerCase().includes(keyword) ||
                            (item.code || '').toLowerCase().includes(keyword) ||
                            (item.category || '').toLowerCase().includes(keyword);

                        const matchesStatus =
                            this.statusFilter === 'All' ||
                            item.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                // Chart bar height
                barHeight(value) {
                    const max = Math.max(
                        ...this.monthlyMovement.flatMap(item => [
                            Number(item.received || 0),
                            Number(item.issued || 0)
                        ]),
                        1
                    );

                    return Math.max((Number(value || 0) / max) * 100, 3);
                },

                // Number formatting
                formatNumber(value) {
                    return Number(value || 0).toLocaleString();
                },

                // Status badge styling
                statusClass(status) {
                    return {
                        'In Stock': 'bg-green-100 text-green-700',
                        'Low Stock': 'bg-amber-100 text-amber-700',
                        'Out of Stock': 'bg-red-100 text-red-700'
                    } [status] || 'bg-gray-100 text-gray-700';
                },

                // Open material details
                openDetails(item) {
                    this.selectedItem = item;
                    this.showDetails = true;
                },

                // Export complete inventory report to CSV
                exportCSV() {
                    const periodLabels = {
                        'this-month': 'This Month',
                        'last-month': 'Last Month',
                        'this-year': 'This Year'
                    };

                    const reportDate = new Date().toLocaleDateString();
                    const rows = [];

                    // Report information
                    rows.push(['GARMENTHUB - INVENTORY REPORT']);
                    rows.push([
                        'Report Period',
                        periodLabels[this.selectedPeriod] || this.selectedPeriod
                    ]);
                    rows.push(['Generated Date', reportDate]);
                    rows.push([]);

                    // Inventory summary
                    rows.push(['INVENTORY SUMMARY']);
                    rows.push(['Total Materials', this.summary.totalMaterials]);
                    rows.push(['Total Stock Quantity', this.summary.totalQuantity]);
                    rows.push(['Low Stock Materials', this.summary.lowStock]);
                    rows.push(['Out of Stock Materials', this.summary.outOfStock]);
                    rows.push([]);

                    // Inventory status
                    rows.push(['INVENTORY STATUS']);
                    rows.push(['Status', 'Number of Materials', 'Percentage']);

                    this.statusBreakdown.forEach(item => {
                        rows.push([
                            item.status,
                            item.count,
                            `${item.percentage}%`
                        ]);
                    });

                    rows.push([]);

                    // Monthly stock movement
                    rows.push(['MONTHLY STOCK MOVEMENT']);
                    rows.push(['Month', 'Stock Received', 'Stock Issued']);

                    this.monthlyMovement.forEach(item => {
                        rows.push([
                            item.month,
                            item.received,
                            item.issued
                        ]);
                    });

                    rows.push([]);

                    // Inventory details
                    rows.push(['INVENTORY DETAILS']);
                    rows.push([
                        'Material Code',
                        'Material Name',
                        'Category',
                        'Current Stock',
                        'Unit',
                        'Reorder Level',
                        'Stock Status'
                    ]);

                    this.filteredItems().forEach(item => {
                        rows.push([
                            item.code,
                            item.name,
                            item.category,
                            item.currentStock,
                            item.unit,
                            item.reorderLevel,
                            item.status
                        ]);
                    });

                    // Convert report data into CSV
                    const csv = rows.map(row =>
                        row.map(value =>
                            `"${String(value ?? '').replace(/"/g, '""')}"`
                        ).join(',')
                    ).join('\r\n');

                    // Create downloadable CSV file
                    const blob = new Blob(['\uFEFF' + csv], {
                        type: 'text/csv;charset=utf-8;'
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download =
                        `garmenthub-inventory-report-${new Date().toISOString().slice(0, 10)}.csv`;

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    URL.revokeObjectURL(url);
                }
            };
        }
    </script>
@endpush
