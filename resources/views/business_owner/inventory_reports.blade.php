@extends('layouts.app')

@section('title', 'Inventory Reports')

@section('content')
    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8" x-data="inventoryReportsPage()">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Inventory Reports</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Monitor inventory levels, stock movements, and material availability.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <select x-model="selectedPeriod"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:ring-purple-500">
                    <option value="this-month">This Month</option>
                    <option value="last-month">Last Month</option>
                    <option value="this-year">This Year</option>
                </select>

                <button @click="exportCSV()"
                    class="inline-flex items-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-purple-800">
                    <x-icon name="download" class="h-4 w-4" />
                    Export Report
                </button>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Materials</p>
                    <div class="rounded-lg bg-purple-100 p-2.5">
                        <x-icon name="package" class="h-5 w-5 text-purple-700" />
                    </div>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-gray-900" x-text="summary.totalMaterials"></h2>
                <p class="mt-1 text-xs text-gray-500">Materials in inventory</p>
            </div>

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

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Low Stock Materials</p>
                    <div class="rounded-lg bg-amber-100 p-2.5">
                        <x-icon name="alert-triangle" class="h-5 w-5 text-amber-700" />
                    </div>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-amber-600" x-text="summary.lowStock"></h2>
                <p class="mt-1 text-xs text-gray-500">Materials requiring attention</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Out of Stock</p>
                    <div class="rounded-lg bg-red-100 p-2.5">
                        <x-icon name="package-x" class="h-5 w-5 text-red-700" />
                    </div>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-red-600" x-text="summary.outOfStock"></h2>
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
                                    <div class="flex h-full w-1/2 items-end justify-center">
                                        <div class="w-full max-w-10 rounded-t-md bg-purple-600 transition-all"
                                            :style="`height: ${barHeight(item.received)}%`"
                                            :title="`Received: ${formatNumber(item.received)}`"></div>
                                    </div>
                                    <div class="flex h-full w-1/2 items-end justify-center">
                                        <div class="w-full max-w-10 rounded-t-md bg-purple-200 transition-all"
                                            :style="`height: ${barHeight(item.issued)}%`"
                                            :title="`Issued: ${formatNumber(item.issued)}`"></div>
                                    </div>
                                </div>
                                <span class="mt-3 text-xs font-medium text-gray-500" x-text="item.month"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <p class="mt-3 text-center text-xs text-gray-400">
                    Quantity (units) · Demo report data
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
                                    :style="`width: ${item.percentage}%`"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-8 rounded-lg bg-purple-50 p-4">
                    <div class="flex items-start gap-3">
                        <x-icon name="info" class="mt-0.5 h-5 w-5 text-purple-700" />
                        <p class="text-sm text-purple-800">
                            Review low-stock materials regularly to avoid interruptions
                            in production.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Inventory Report Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Inventory Details</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Review material quantities and stock availability.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <x-icon name="search"
                                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input type="text" x-model="search" placeholder="Search materials..."
                                class="w-full rounded-lg border border-gray-300 py-2.5 pl-9 pr-4 text-sm focus:border-purple-500 focus:ring-purple-500 sm:w-64">
                        </div>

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
                                    <button @click="openDetails(item)"
                                        class="font-medium text-purple-700 hover:text-purple-900">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredItems().length === 0">
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                No inventory records found.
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

                        <button @click="openDetails(item)"
                            class="mt-4 text-sm font-medium text-purple-700 hover:text-purple-900">
                            View Details
                        </button>
                    </div>
                </template>

                <div x-show="filteredItems().length === 0" class="px-4 py-10 text-center text-sm text-gray-500">
                    No inventory records found.
                </div>
            </div>

            <div class="border-t border-gray-200 px-5 py-4">
                <p class="text-xs text-gray-500">
                    Showing <span x-text="filteredItems().length"></span>
                    of <span x-text="items.length"></span> materials
                </p>
            </div>
        </div>

        {{-- Material Details Modal --}}
        <div x-show="showDetails" x-cloak x-transition.opacity @keydown.escape.window="showDetails = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4">

            <div @click.outside="showDetails = false" x-transition class="w-full max-w-lg rounded-xl bg-white shadow-xl">

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Material Details</h2>
                    <button @click="showDetails = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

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
                        <p class="text-sm text-gray-600" x-text="selectedItem?.notes"></p>
                    </div>
                </div>

                <div class="flex justify-end border-t border-gray-200 px-6 py-4">
                    <button @click="showDetails = false"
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

                items: [{
                        id: 1,
                        name: 'Cotton Fabric',
                        code: 'MAT-001',
                        category: 'Fabric',
                        currentStock: 450,
                        reorderLevel: 200,
                        unit: 'yards',
                        status: 'In Stock',
                        notes: 'Stock level is sufficient for current production requirements.'
                    },
                    {
                        id: 2,
                        name: 'Polyester Thread',
                        code: 'MAT-002',
                        category: 'Accessories',
                        currentStock: 35,
                        reorderLevel: 100,
                        unit: 'spools',
                        status: 'Low Stock',
                        notes: 'Stock is below the reorder level. A replenishment request may be required.'
                    }
                ],

                monthlyMovement: [{
                        month: 'Jul',
                        received: 850,
                        issued: 620
                    },
                    {
                        month: 'Aug',
                        received: 900,
                        issued: 700
                    },
                    {
                        month: 'Sep',
                        received: 750,
                        issued: 680
                    },
                    {
                        month: 'Oct',
                        received: 1100,
                        issued: 850
                    },
                    {
                        month: 'Nov',
                        received: 950,
                        issued: 780
                    },
                    {
                        month: 'Dec',
                        received: 1200,
                        issued: 900
                    }
                ],

                get summary() {
                    return {
                        totalMaterials: this.items.length,
                        totalQuantity: this.items.reduce((sum, item) => sum + item.currentStock, 0),
                        lowStock: this.items.filter(item => item.status === 'Low Stock').length,
                        outOfStock: this.items.filter(item => item.status === 'Out of Stock').length
                    };
                },

                get statusBreakdown() {
                    const total = this.items.length || 1;

                    return [{
                            status: 'In Stock',
                            count: this.items.filter(item => item.status === 'In Stock').length,
                            color: 'bg-purple-600'
                        },
                        {
                            status: 'Low Stock',
                            count: this.items.filter(item => item.status === 'Low Stock').length,
                            color: 'bg-amber-500'
                        },
                        {
                            status: 'Out of Stock',
                            count: this.items.filter(item => item.status === 'Out of Stock').length,
                            color: 'bg-red-500'
                        }
                    ].map(item => ({
                        ...item,
                        percentage: Math.round((item.count / total) * 100)
                    }));
                },

                filteredItems() {
                    return this.items.filter(item => {
                        const keyword = this.search.toLowerCase();

                        const matchesSearch =
                            item.name.toLowerCase().includes(keyword) ||
                            item.code.toLowerCase().includes(keyword) ||
                            item.category.toLowerCase().includes(keyword);

                        const matchesStatus =
                            this.statusFilter === 'All' ||
                            item.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                barHeight(value) {
                    const max = Math.max(
                        ...this.monthlyMovement.flatMap(item => [item.received, item.issued]),
                        1
                    );

                    return Math.max((value / max) * 100, 3);
                },

                formatNumber(value) {
                    return Number(value || 0).toLocaleString();
                },

                statusClass(status) {
                    return {
                        'In Stock': 'bg-green-100 text-green-700',
                        'Low Stock': 'bg-amber-100 text-amber-700',
                        'Out of Stock': 'bg-red-100 text-red-700'
                    } [status] || 'bg-gray-100 text-gray-700';
                },

                openDetails(item) {
                    this.selectedItem = item;
                    this.showDetails = true;
                },

                exportCSV() {
                    const headers = [
                        'Material Code',
                        'Material Name',
                        'Category',
                        'Current Stock',
                        'Unit',
                        'Reorder Level',
                        'Status'
                    ];

                    const rows = this.filteredItems().map(item => [
                        item.code,
                        item.name,
                        item.category,
                        item.currentStock,
                        item.unit,
                        item.reorderLevel,
                        item.status
                    ]);

                    const csv = [headers, ...rows]
                        .map(row => row.map(value =>
                            `"${String(value).replace(/"/g, '""')}"`
                        ).join(','))
                        .join('\n');

                    const blob = new Blob(['\uFEFF' + csv], {
                        type: 'text/csv;charset=utf-8;'
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'inventory-report.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                }
            };
        }
    </script>
@endpush
