@extends('layouts.app')

@section('content')
    @php
        $goods = $finishedGoods ?? collect();

        $goodsCollection = method_exists($goods, 'getCollection') ? $goods->getCollection() : $goods;

        $totalGoods = $totalGoods ?? $goodsCollection->count();

        $inStockGoods =
            $inStockGoods ??
            $goodsCollection
                ->filter(function ($item) {
                    return (float) data_get($item, 'available_quantity', 0) >
                        (float) data_get($item, 'reorder_level', 0);
                })
                ->count();

        $lowStockGoods =
            $lowStockGoods ??
            $goodsCollection
                ->filter(function ($item) {
                    $quantity = (float) data_get($item, 'available_quantity', 0);
                    $reorder = (float) data_get($item, 'reorder_level', 0);

                    return $quantity > 0 && $quantity <= $reorder;
                })
                ->count();

        $outOfStockGoods =
            $outOfStockGoods ??
            $goodsCollection
                ->filter(function ($item) {
                    return (float) data_get($item, 'available_quantity', 0) <= 0;
                })
                ->count();

        $categories = $categories ?? collect();
        $units = $units ?? collect();
    @endphp

    <div class="space-y-6" x-data="{ showAddGoodsModal: false }" @keydown.escape.window="showAddGoodsModal = false">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Finished Goods
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Monitor completed products and manage finished goods inventory.
                </p>
            </div>

            <button type="button" @click="showAddGoodsModal = true"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Finished Goods
            </button>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Goods --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Products</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-900">
                            {{ number_format($totalGoods) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Registered finished goods</p>
                    </div>
                    <div class="rounded-lg bg-purple-100 p-3">
                        <svg class="h-6 w-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- In Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">In Stock</p>
                        <h3 class="mt-2 text-2xl font-bold text-green-600">
                            {{ number_format($inStockGoods) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Products with sufficient stock</p>
                    </div>
                    <div class="rounded-lg bg-green-100 p-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Low Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Low Stock</p>
                        <h3 class="mt-2 text-2xl font-bold text-amber-600">
                            {{ number_format($lowStockGoods) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Products below reorder level</p>
                    </div>
                    <div class="rounded-lg bg-amber-100 p-3">
                        <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Out of Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Out of Stock</p>
                        <h3 class="mt-2 text-2xl font-bold text-red-600">
                            {{ number_format($outOfStockGoods) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Products with no available stock</p>
                    </div>
                    <div class="rounded-lg bg-red-100 p-3">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Inventory Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Finished Goods Inventory
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            View and monitor all completed products in your warehouse.
                        </p>
                    </div>

                    {{-- Search and Filters --}}
                    <form method="GET" action="{{ url()->current() }}" class="flex flex-col gap-2 sm:flex-row">

                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search products..."
                                class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-56">
                        </div>

                        <select name="status"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            <option value="">All Stock Status</option>
                            <option value="in_stock" @selected(request('status') === 'in_stock')>In Stock</option>
                            <option value="low_stock" @selected(request('status') === 'low_stock')>Low Stock</option>
                            <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>Out of Stock</option>
                        </select>

                        <button type="submit"
                            class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-800">
                            Filter
                        </button>

                        <a href="{{ url()->current() }}"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50">
                            Reset
                        </a>
                    </form>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Category</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Available Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Reorder Level</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Stock Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($goods as $item)
                            @php
                                $quantity = (float) data_get($item, 'available_quantity', 0);
                                $reorderLevel = (float) data_get($item, 'reorder_level', 0);

                                if ($quantity <= 0) {
                                    $status = 'Out of Stock';
                                    $statusClass = 'bg-red-100 text-red-700';
                                    $dotClass = 'bg-red-500';
                                } elseif ($quantity <= $reorderLevel) {
                                    $status = 'Low Stock';
                                    $statusClass = 'bg-amber-100 text-amber-700';
                                    $dotClass = 'bg-amber-500';
                                } else {
                                    $status = 'In Stock';
                                    $statusClass = 'bg-green-100 text-green-700';
                                    $dotClass = 'bg-green-500';
                                }
                            @endphp

                            <tr class="transition hover:bg-purple-50/40">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ data_get($item, 'product_name', data_get($item, 'name', 'Unnamed Product')) }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        Code: {{ data_get($item, 'product_code', data_get($item, 'product_sku', '—')) }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ data_get($item, 'category.name', '—') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-semibold text-gray-900">
                                        {{ number_format($quantity, 2) }}
                                    </span>
                                    <span class="ml-1 text-xs text-gray-500">
                                        {{ data_get($item, 'unit.abbreviation', data_get($item, 'unit.name', 'units')) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ number_format($reorderLevel, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ $status }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <button type="button" disabled
                                        class="cursor-not-allowed rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-400">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-100">
                                        <svg class="h-7 w-7 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">
                                        No finished goods found
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Completed products will appear here once they are added to finished goods inventory.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if (method_exists($goods, 'links'))
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $goods->links() }}
                </div>
            @endif
        </div>

        {{-- Information Note --}}
        <div class="flex items-start gap-3 rounded-xl border border-purple-100 bg-purple-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-purple-700" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-purple-900">
                    Finished Goods Inventory Information
                </h3>
                <p class="mt-1 text-sm text-purple-800">
                    Finished goods are products that have completed production and passed the required quality checks.
                    Their stock quantities should increase when completed goods are accepted into inventory
                    and decrease when goods are dispatched or otherwise removed.
                </p>
            </div>
        </div>

        {{-- Add Finished Goods Modal --}}
        <div x-cloak x-show="showAddGoodsModal" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/50 p-4"
            @click.self="showAddGoodsModal = false">
            <div x-show="showAddGoodsModal" x-transition
                class="my-8 w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-xl">
                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Add Finished Goods
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Record a completed product in your finished goods inventory.
                        </p>
                    </div>

                    <button type="button" @click="showAddGoodsModal = false"
                        class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Form --}}
                <form method="POST" action="#" @submit.prevent
                    class="max-h-[70vh] space-y-5 overflow-y-auto px-6 py-6">
                    @csrf

                    <div class="rounded-lg border border-purple-100 bg-purple-50 p-4">
                        <p class="text-sm text-purple-800">
                            Only add products that have completed production and passed quality inspection.
                        </p>
                    </div>

                    {{-- Product Information --}}
                    <div>
                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Product Information
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label for="product_name" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Product Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="product_name" name="product_name" required
                                    placeholder="Enter product name"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div>
                                <label for="product_code" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Product Code
                                </label>
                                <input type="text" id="product_code" name="product_code"
                                    placeholder="Enter product code"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div>
                                <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Product Category
                                </label>
                                <select id="category_id" name="category_id"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                    <option value="">Select category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ data_get($category, 'id') }}">
                                            {{ data_get($category, 'name', data_get($category, 'category_name', '')) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="measurement_unit_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Measurement Unit
                                </label>
                                <select id="measurement_unit_id" name="measurement_unit_id"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                    <option value="">Select unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ data_get($unit, 'id') }}">
                                            {{ data_get($unit, 'name', data_get($unit, 'unit_name', '')) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>

                    {{-- Inventory Information --}}
                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Inventory Information
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label for="available_quantity" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Available Quantity <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="available_quantity" name="available_quantity" min="0"
                                    step="0.01" required placeholder="0.00"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                <p class="mt-1 text-xs text-gray-400">
                                    Quantity of completed goods accepted into inventory.
                                </p>
                            </div>

                            <div>
                                <label for="reorder_level" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Reorder Level
                                </label>
                                <input type="number" id="reorder_level" name="reorder_level" min="0"
                                    step="0.01" value="0" placeholder="0.00"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                <p class="mt-1 text-xs text-gray-400">
                                    Minimum quantity before a low-stock alert is shown.
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="border-t border-gray-100 pt-5">
                        <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Description
                        </label>
                        <textarea id="description" name="description" rows="3" placeholder="Enter product details or notes..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></textarea>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="showAddGoodsModal = false"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Cancel
                        </button>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Save Finished Goods
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
