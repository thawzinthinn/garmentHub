@extends('layouts.app')

@section('content')
    @php
        $materials = $materials ?? collect();
        $categories = $categories ?? collect();

        $totalMaterials = $totalMaterials ?? 0;
        $inStockMaterials = $inStockMaterials ?? 0;
        $lowStockMaterials = $lowStockMaterials ?? 0;
        $outOfStockMaterials = $outOfStockMaterials ?? 0;
    @endphp

    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Raw Materials
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage raw material inventory and monitor available stock.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" disabled title="Add Material functionality will be connected later"
                    class="inline-flex cursor-not-allowed items-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white opacity-70">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Material
                </button>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Materials --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Materials
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-gray-900">
                            {{ number_format($totalMaterials) }}
                        </h2>
                    </div>
                    <div class="rounded-lg bg-purple-100 p-3 text-purple-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400">
                    All registered raw materials
                </p>
            </div>

            {{-- In Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            In Stock
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-green-600">
                            {{ number_format($inStockMaterials) }}
                        </h2>
                    </div>
                    <div class="rounded-lg bg-green-100 p-3 text-green-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400">
                    Materials with sufficient stock
                </p>
            </div>

            {{-- Low Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Low Stock
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-amber-600">
                            {{ number_format($lowStockMaterials) }}
                        </h2>
                    </div>
                    <div class="rounded-lg bg-amber-100 p-3 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400">
                    Materials below reorder level
                </p>
            </div>

            {{-- Out of Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Out of Stock
                        </p>
                        <h2 class="mt-2 text-3xl font-bold text-red-600">
                            {{ number_format($outOfStockMaterials) }}
                        </h2>
                    </div>
                    <div class="rounded-lg bg-red-100 p-3 text-red-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-400">
                    Materials with zero available stock
                </p>
            </div>

        </div>

        {{-- Materials Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="border-b border-gray-200 px-5 py-4">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Material Inventory
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            View and monitor your business raw materials.
                        </p>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ method_exists($materials, 'total') ? $materials->total() : $materials->count() }}
                        materials
                    </span>
                </div>
            </div>

            {{-- Search and Filters --}}
            <form method="GET" action="{{ url()->current() }}"
                class="grid grid-cols-1 gap-3 border-b border-gray-200 bg-gray-50 p-5 md:grid-cols-4">

                <div class="md:col-span-2">
                    <label for="search" class="mb-1 block text-xs font-semibold text-gray-600">
                        Search Materials
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" stroke-width="2" />
                            <path stroke-linecap="round" stroke-width="2" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input id="search" type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by material name or code..."
                            class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                    </div>
                </div>

                <div>
                    <label for="category" class="mb-1 block text-xs font-semibold text-gray-600">
                        Category
                    </label>
                    <select id="category" name="category"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ data_get($category, 'id') }}" @selected(request('category') == data_get($category, 'id'))>
                                {{ data_get($category, 'name') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-1 block text-xs font-semibold text-gray-600">
                        Stock Status
                    </label>
                    <select id="status" name="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                        <option value="">All Status</option>
                        <option value="in_stock" @selected(request('status') === 'in_stock')>
                            In Stock
                        </option>
                        <option value="low_stock" @selected(request('status') === 'low_stock')>
                            Low Stock
                        </option>
                        <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>
                            Out of Stock
                        </option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-4 md:justify-end">
                    <a href="{{ url()->current() }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                        Reset
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-purple-700 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-800">
                        Apply Filters
                    </button>
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Material
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Category
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Available Stock
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Reorder Level
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse($materials as $material)
                            @php
                                $quantity = (float) data_get($material, 'available_quantity', 0);
                                $reorderLevel = (float) data_get($material, 'reorder_level', 0);

                                if ($quantity <= 0) {
                                    $stockStatus = 'out_of_stock';
                                } elseif ($quantity <= $reorderLevel) {
                                    $stockStatus = 'low_stock';
                                } else {
                                    $stockStatus = 'in_stock';
                                }

                                $statusStyles = [
                                    'in_stock' => 'bg-green-100 text-green-700',
                                    'low_stock' => 'bg-amber-100 text-amber-700',
                                    'out_of_stock' => 'bg-red-100 text-red-700',
                                ];

                                $statusLabels = [
                                    'in_stock' => 'In Stock',
                                    'low_stock' => 'Low Stock',
                                    'out_of_stock' => 'Out of Stock',
                                ];
                            @endphp

                            <tr class="transition hover:bg-purple-50/30">

                                {{-- Material Information --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ data_get($material, 'material_name', 'Unnamed Material') }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ data_get($material, 'material_code', 'No code') }}
                                    </div>
                                </td>

                                {{-- Category --}}
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ data_get($material, 'category.name', 'Uncategorized') }}
                                </td>

                                {{-- Available Stock --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-semibold text-gray-900">
                                        {{ number_format($quantity, 2) }}
                                    </span>
                                    <span class="ml-1 text-xs text-gray-500">
                                        {{ data_get($material, 'unit.abbreviation', data_get($material, 'unit.name', '')) }}
                                    </span>
                                </td>

                                {{-- Reorder Level --}}
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ number_format($reorderLevel, 2) }}
                                    <span class="text-xs text-gray-400">
                                        {{ data_get($material, 'unit.abbreviation', '') }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$stockStatus] }}">
                                        {{ $statusLabels[$stockStatus] }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" disabled title="View details will be connected later"
                                            class="cursor-not-allowed rounded-lg border border-gray-200 p-2 text-gray-400 opacity-70">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z" />
                                            </svg>
                                        </button>

                                        <button type="button" disabled title="Stock movement will be connected later"
                                            class="cursor-not-allowed rounded-lg border border-gray-200 p-2 text-gray-400 opacity-70">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16V4m0 0L3 8m4-4l4 4m6 4v12m0 0l-4-4m4 4l4-4" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-100 text-purple-700">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                                        No raw materials found
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Raw materials will appear here when they are added to your inventory.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if (method_exists($materials, 'links'))
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif

        </div>

        {{-- Information Note --}}
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-purple-100 bg-purple-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-purple-700" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-purple-900">
                    Inventory Management
                </h3>
                <p class="mt-1 text-sm text-purple-800">
                    Monitor available raw materials and reorder levels.
                    Use stock movements to track material receipts and usage.
                    Low-stock materials should be reported to the Business Owner
                    for purchasing decisions.
                </p>
            </div>
        </div>

    </div>
@endsection
