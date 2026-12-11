@extends('layouts.app')

@section('title', 'Inventory Overview')

@section('content')
<div
    x-data="inventoryOverviewPage()"
    class="min-h-screen bg-gray-50 p-4 sm:p-6 lg:p-8"
>
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-purple-600">
                    Business Owner / Business Overview
                </p>
                <h1 class="mt-1 text-2xl font-bold text-gray-900">
                    Inventory Overview
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Monitor material quantities, stock levels, and inventory movements.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="exportInventory()"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3"/>
                    </svg>
                    Export
                </button>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-lg bg-purple-100 p-3 text-purple-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700">
                        All materials
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Total Materials</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="materials.length"></h2>
                <p class="mt-1 text-xs text-gray-400">Registered inventory items</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-lg bg-amber-100 p-3 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                    </div>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                        Attention needed
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Low Stock Items</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="lowStockCount"></h2>
                <p class="mt-1 text-xs text-gray-400">Items below minimum stock level</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-lg bg-red-100 p-3 text-red-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 8v4m0 4h.01M5.5 19h13a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.77 16a2 2 0 001.73 3z"/>
                        </svg>
                    </div>
                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                        Critical
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Out of Stock</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900" x-text="outOfStockCount"></h2>
                <p class="mt-1 text-xs text-gray-400">Items with zero available quantity</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="rounded-lg bg-emerald-100 p-3 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 8c-2.2 0-4 1.12-4 2.5S9.8 13 12 13s4 1.12 4 2.5S14.2 18 12 18m0-10V6m0 14v-2m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                        Current value
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Inventory Value</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900">
                    <span x-text="formatCurrency(totalInventoryValue)"></span>
                </h2>
                <p class="mt-1 text-xs text-gray-400">Estimated value of available stock</p>
            </div>
        </div>

        {{-- Stock Overview --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Stock Level Overview</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Current quantities compared with minimum stock levels.
                        </p>
                    </div>
                    <span class="text-xs font-medium text-gray-400">Demo inventory data</span>
                </div>

                <div class="mt-6 space-y-6">
                    <template x-for="material in materials" :key="material.id">
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800" x-text="material.name"></p>
                                    <p class="text-xs text-gray-400" x-text="material.category"></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-gray-900">
                                        <span x-text="material.quantity"></span>
                                        <span x-text="material.unit"></span>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Minimum: <span x-text="material.minimum"></span>
                                    </p>
                                </div>
                            </div>

                            <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                                <div
                                    class="h-full rounded-full transition-all"
                                    :class="stockColor(material)"
                                    :style="`width: ${stockPercentage(material)}%`"
                                ></div>
                            </div>

                            <div class="mt-1 flex justify-between text-xs text-gray-400">
                                <span>0</span>
                                <span x-text="material.maximum + ' ' + material.unit"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Stock Status --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-gray-900">Stock Status</h2>
                <p class="mt-1 text-sm text-gray-500">Inventory condition summary</p>

                <div class="mt-6 space-y-5">
                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-gray-600">In Stock</span>
                            <span class="font-semibold text-gray-900" x-text="normalStockCount"></span>
                        </div>
                        <div class="h-2 rounded-full bg-gray-100">
                            <div class="h-2 rounded-full bg-emerald-500"
                                :style="`width: ${statusPercentage(normalStockCount)}%`"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-gray-600">Low Stock</span>
                            <span class="font-semibold text-gray-900" x-text="lowStockCount"></span>
                        </div>
                        <div class="h-2 rounded-full bg-gray-100">
                            <div class="h-2 rounded-full bg-amber-500"
                                :style="`width: ${statusPercentage(lowStockCount)}%`"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-gray-600">Out of Stock</span>
                            <span class="font-semibold text-gray-900" x-text="outOfStockCount"></span>
                        </div>
                        <div class="h-2 rounded-full bg-gray-100">
                            <div class="h-2 rounded-full bg-red-500"
                                :style="`width: ${statusPercentage(outOfStockCount)}%`"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-7 rounded-lg border border-purple-100 bg-purple-50 p-4">
                    <p class="text-sm font-semibold text-purple-900">Inventory reminder</p>
                    <p class="mt-1 text-xs leading-5 text-purple-700">
                        Review low-stock materials and coordinate replenishment with your suppliers.
                    </p>
                </div>
            </div>
        </div>

        {{-- Inventory Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Inventory Materials</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            View and monitor the current stock of your materials.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="M20 20l-4-4"/>
                            </svg>
                            <input
                                type="text"
                                x-model="search"
                                placeholder="Search materials..."
                                class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-56"
                            >
                        </div>

                        <select
                            x-model="statusFilter"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"
                        >
                            <option value="all">All Status</option>
                            <option value="In Stock">In Stock</option>
                            <option value="Low Stock">Low Stock</option>
                            <option value="Out of Stock">Out of Stock</option>
                        </select>

                        <select
                            x-model="categoryFilter"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"
                        >
                            <option value="all">All Categories</option>
                            <option value="Fabric">Fabric</option>
                            <option value="Accessories">Accessories</option>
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
                            <th class="px-5 py-4 font-semibold">Category</th>
                            <th class="px-5 py-4 font-semibold">Available Stock</th>
                            <th class="px-5 py-4 font-semibold">Minimum Stock</th>
                            <th class="px-5 py-4 font-semibold">Unit Cost</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <template x-for="material in filteredMaterials" :key="material.id">
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-900" x-text="material.name"></p>
                                    <p class="mt-1 text-xs text-gray-400" x-text="material.code"></p>
                                </td>
                                <td class="px-5 py-4 text-gray-600" x-text="material.category"></td>
                                <td class="px-5 py-4 font-semibold text-gray-900">
                                    <span x-text="material.quantity"></span>
                                    <span class="text-xs font-normal text-gray-500" x-text="material.unit"></span>
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    <span x-text="material.minimum"></span>
                                    <span x-text="material.unit"></span>
                                </td>
                                <td class="px-5 py-4 text-gray-600" x-text="formatCurrency(material.unitCost)"></td>
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="statusClass(material)"
                                        x-text="getStatus(material)"
                                    ></span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <button
                                        type="button"
                                        @click="viewMaterial(material)"
                                        class="font-semibold text-purple-700 hover:text-purple-900"
                                    >
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredMaterials.length === 0">
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                No inventory materials found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="divide-y divide-gray-100 md:hidden">
                <template x-for="material in filteredMaterials" :key="material.id">
                    <div class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-gray-900" x-text="material.name"></p>
                                <p class="mt-1 text-xs text-gray-400" x-text="material.code"></p>
                            </div>
                            <span
                                class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="statusClass(material)"
                                x-text="getStatus(material)"
                            ></span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-400">Available Stock</p>
                                <p class="mt-1 font-semibold text-gray-800">
                                    <span x-text="material.quantity"></span>
                                    <span x-text="material.unit"></span>
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Minimum Stock</p>
                                <p class="mt-1 font-semibold text-gray-800">
                                    <span x-text="material.minimum"></span>
                                    <span x-text="material.unit"></span>
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Category</p>
                                <p class="mt-1 text-gray-700" x-text="material.category"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Unit Cost</p>
                                <p class="mt-1 text-gray-700" x-text="formatCurrency(material.unitCost)"></p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="viewMaterial(material)"
                            class="w-full rounded-lg border border-purple-200 px-3 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50"
                        >
                            View Details
                        </button>
                    </div>
                </template>

                <div
                    x-show="filteredMaterials.length === 0"
                    class="px-5 py-10 text-center text-sm text-gray-500"
                >
                    No inventory materials found.
                </div>
            </div>

            <div class="border-t border-gray-200 bg-gray-50 px-5 py-3">
                <p class="text-xs text-gray-500">
                    Showing <span x-text="filteredMaterials.length"></span>
                    of <span x-text="materials.length"></span> materials
                </p>
            </div>
        </div>

        {{-- Recent Stock Movements --}}
        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-5">
                <h2 class="text-base font-bold text-gray-900">Recent Stock Movements</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Latest inventory receiving and usage activities.
                </p>
            </div>

            <div class="divide-y divide-gray-100">
                <template x-for="movement in movements" :key="movement.id">
                    <div class="flex items-center justify-between gap-4 p-5">
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
                                :class="movement.type === 'Received' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700'"
                            >
                                <svg x-show="movement.type === 'Received'" class="h-5 w-5"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 5v14m-7-7l7 7 7-7"/>
                                </svg>
                                <svg x-show="movement.type === 'Used'" class="h-5 w-5"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19V5m-7 7l7-7 7 7"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900" x-text="movement.material"></p>
                                <p class="mt-1 text-xs text-gray-500" x-text="movement.reference"></p>
                            </div>
                        </div>

                        <div class="shrink-0 text-right">
                            <p
                                class="text-sm font-bold"
                                :class="movement.type === 'Received' ? 'text-emerald-600' : 'text-orange-600'"
                                x-text="(movement.type === 'Received' ? '+' : '-') + movement.quantity + ' ' + movement.unit"
                            ></p>
                            <p class="mt-1 text-xs text-gray-400" x-text="movement.date"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>

    {{-- Material Details Modal --}}
    <div
        x-show="showDetails"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
        @keydown.escape.window="showDetails = false"
        @click.self="showDetails = false"
    >
        <div class="w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Material Details</h3>
                    <p class="mt-1 text-xs text-gray-500">Inventory item information</p>
                </div>
                <button
                    type="button"
                    @click="showDetails = false"
                    class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="space-y-5 p-6" x-show="selectedMaterial">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Material Name</p>
                    <p class="mt-1 text-lg font-bold text-gray-900" x-text="selectedMaterial?.name"></p>
                    <p class="mt-1 text-sm text-gray-500" x-text="selectedMaterial?.code"></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Available Stock</p>
                        <p class="mt-1 text-xl font-bold text-gray-900">
                            <span x-text="selectedMaterial?.quantity"></span>
                            <span class="text-sm font-medium" x-text="selectedMaterial?.unit"></span>
                        </p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Minimum Stock</p>
                        <p class="mt-1 text-xl font-bold text-gray-900">
                            <span x-text="selectedMaterial?.minimum"></span>
                            <span class="text-sm font-medium" x-text="selectedMaterial?.unit"></span>
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Category</span>
                        <span class="font-medium text-gray-800" x-text="selectedMaterial?.category"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Unit Cost</span>
                        <span class="font-medium text-gray-800" x-text="formatCurrency(selectedMaterial?.unitCost || 0)"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Stock Value</span>
                        <span class="font-semibold text-gray-900" x-text="formatCurrency((selectedMaterial?.quantity || 0) * (selectedMaterial?.unitCost || 0))"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Stock Status</span>
                        <span
                            class="rounded-full px-2.5 py-1 text-xs font-semibold"
                            :class="selectedMaterial ? statusClass(selectedMaterial) : ''"
                            x-text="selectedMaterial ? getStatus(selectedMaterial) : ''"
                        ></span>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 text-right">
                <button
                    type="button"
                    @click="showDetails = false"
                    class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-800"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function inventoryOverviewPage() {
        return {
            search: '',
            statusFilter: 'all',
            categoryFilter: 'all',
            showDetails: false,
            selectedMaterial: null,

            // Demo inventory materials
            materials: [
                {
                    id: 1,
                    code: 'MAT-001',
                    name: 'Cotton Fabric',
                    category: 'Fabric',
                    quantity: 120,
                    minimum: 50,
                    maximum: 200,
                    unit: 'Rolls',
                    unitCost: 30000,
                },
                {
                    id: 2,
                    code: 'MAT-002',
                    name: 'Polyester Thread',
                    category: 'Accessories',
                    quantity: 18,
                    minimum: 30,
                    maximum: 100,
                    unit: 'Cones',
                    unitCost: 15000,
                },
            ],

            movements: [
                {
                    id: 1,
                    material: 'Cotton Fabric',
                    reference: 'PO-2026-001 · Purchase Order',
                    type: 'Received',
                    quantity: 50,
                    unit: 'Rolls',
                    date: '09 Dec 2026',
                },
                {
                    id: 2,
                    material: 'Polyester Thread',
                    reference: 'PRD-2026-002 · Production Usage',
                    type: 'Used',
                    quantity: 12,
                    unit: 'Cones',
                    date: '08 Dec 2026',
                },
                {
                    id: 3,
                    material: 'Cotton Fabric',
                    reference: 'PRD-2026-001 · Production Usage',
                    type: 'Used',
                    quantity: 20,
                    unit: 'Rolls',
                    date: '07 Dec 2026',
                },
            ],

            get lowStockCount() {
                return this.materials.filter(
                    item => item.quantity > 0 && item.quantity <= item.minimum
                ).length;
            },

            get outOfStockCount() {
                return this.materials.filter(item => item.quantity === 0).length;
            },

            get normalStockCount() {
                return this.materials.filter(
                    item => item.quantity > item.minimum
                ).length;
            },

            get totalInventoryValue() {
                return this.materials.reduce(
                    (total, item) => total + (item.quantity * item.unitCost),
                    0
                );
            },

            get filteredMaterials() {
                return this.materials.filter(item => {
                    const matchesSearch =
                        item.name.toLowerCase().includes(this.search.toLowerCase()) ||
                        item.code.toLowerCase().includes(this.search.toLowerCase());

                    const matchesCategory =
                        this.categoryFilter === 'all' ||
                        item.category === this.categoryFilter;

                    const matchesStatus =
                        this.statusFilter === 'all' ||
                        this.getStatus(item) === this.statusFilter;

                    return matchesSearch && matchesCategory && matchesStatus;
                });
            },

            getStatus(item) {
                if (item.quantity === 0) return 'Out of Stock';
                if (item.quantity <= item.minimum) return 'Low Stock';
                return 'In Stock';
            },

            statusClass(item) {
                const status = this.getStatus(item);

                if (status === 'Out of Stock') {
                    return 'bg-red-100 text-red-700';
                }

                if (status === 'Low Stock') {
                    return 'bg-amber-100 text-amber-700';
                }

                return 'bg-emerald-100 text-emerald-700';
            },

            stockColor(item) {
                const status = this.getStatus(item);

                if (status === 'Out of Stock') return 'bg-red-500';
                if (status === 'Low Stock') return 'bg-amber-500';

                return 'bg-emerald-500';
            },

            stockPercentage(item) {
                if (item.maximum <= 0) return 0;

                return Math.min(
                    100,
                    Math.max(0, (item.quantity / item.maximum) * 100)
                );
            },

            statusPercentage(count) {
                if (this.materials.length === 0) return 0;

                return (count / this.materials.length) * 100;
            },

            formatCurrency(amount) {
                return new Intl.NumberFormat('en-US', {
                    maximumFractionDigits: 0,
                }).format(amount) + ' MMK';
            },

            viewMaterial(material) {
                this.selectedMaterial = material;
                this.showDetails = true;
            },

            exportInventory() {
                const headers = [
                    'Material Code',
                    'Material Name',
                    'Category',
                    'Available Stock',
                    'Unit',
                    'Minimum Stock',
                    'Unit Cost',
                    'Status',
                ];

                const rows = this.filteredMaterials.map(item => [
                    item.code,
                    item.name,
                    item.category,
                    item.quantity,
                    item.unit,
                    item.minimum,
                    item.unitCost,
                    this.getStatus(item),
                ]);

                const csv = [headers, ...rows]
                    .map(row => row.map(value => `"${String(value).replace(/"/g, '""')}"`).join(','))
                    .join('\n');

                const blob = new Blob([csv], {
                    type: 'text/csv;charset=utf-8;',
                });

                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'inventory-overview.csv';
                link.click();

                URL.revokeObjectURL(url);
            },
        };
    }
</script>
@endsection