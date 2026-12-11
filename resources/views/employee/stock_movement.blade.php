@extends('layouts.app')

@section('content')
    @php
        $movements = $stockMovements ?? collect();

        $movementCollection = method_exists($movements, 'getCollection') ? $movements->getCollection() : $movements;

        $totalMovements = $totalMovements ?? $movementCollection->count();

        $stockInCount =
            $stockInCount ??
            $movementCollection->filter(fn($item) => data_get($item, 'movement_type') === 'stock_in')->count();

        $stockOutCount =
            $stockOutCount ??
            $movementCollection->filter(fn($item) => data_get($item, 'movement_type') === 'stock_out')->count();

        $adjustmentCount =
            $adjustmentCount ??
            $movementCollection->filter(fn($item) => data_get($item, 'movement_type') === 'adjustment')->count();
    @endphp

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="space-y-6" x-data="{ showRecordMovementModal: false }">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Stock Movements
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Track inventory movements, stock changes, and transaction history.
                </p>
            </div>

            {{-- Record Movement Button --}}
            <button type="button" @click="showRecordMovementModal = true"
                class="inline-flex items-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Record Movement
            </button>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Movements --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Movements</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-900">
                            {{ number_format($totalMovements) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Recorded inventory transactions</p>
                    </div>
                    <div class="rounded-lg bg-purple-100 p-3">
                        <svg class="h-6 w-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4M16 17H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Stock In --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Stock In</p>
                        <h3 class="mt-2 text-2xl font-bold text-green-600">
                            {{ number_format($stockInCount) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Inventory received or added</p>
                    </div>
                    <div class="rounded-lg bg-green-100 p-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19V5m-7 7l7-7 7 7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Stock Out --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Stock Out</p>
                        <h3 class="mt-2 text-2xl font-bold text-red-600">
                            {{ number_format($stockOutCount) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Inventory issued or removed</p>
                    </div>
                    <div class="rounded-lg bg-red-100 p-3">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v14m7-7l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Adjustments --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Adjustments</p>
                        <h3 class="mt-2 text-2xl font-bold text-amber-600">
                            {{ number_format($adjustmentCount) }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">Corrected stock records</p>
                    </div>
                    <div class="rounded-lg bg-amber-100 p-3">
                        <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v8m-4-4h8M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Movement History --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- Table Header and Filters --}}
            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Inventory Movement History
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Review all stock transactions and quantity changes.
                        </p>
                    </div>

                    <form method="GET" action="{{ url()->current() }}"
                        class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">

                        {{-- Search --}}
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search product or reference..."
                                class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-60">
                        </div>

                        {{-- Movement Type --}}
                        <select name="type"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            <option value="">All Movement Types</option>
                            <option value="stock_in" @selected(request('type') === 'stock_in')>Stock In</option>
                            <option value="stock_out" @selected(request('type') === 'stock_out')>Stock Out</option>
                            <option value="adjustment" @selected(request('type') === 'adjustment')>Adjustment</option>
                            <option value="transfer" @selected(request('type') === 'transfer')>Transfer</option>
                        </select>

                        {{-- Date --}}
                        <input type="date" name="date" value="{{ request('date') }}"
                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">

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

            {{-- Movement Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Reference
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Product / Material
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Movement Type
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Quantity
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Previous Stock
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                New Stock
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Recorded By
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse($movements as $movement)
                            @php
                                $type = data_get($movement, 'movement_type', '');

                                $typeLabels = [
                                    'stock_in' => 'Stock In',
                                    'stock_out' => 'Stock Out',
                                    'adjustment' => 'Adjustment',
                                    'transfer' => 'Transfer',
                                ];

                                $typeClasses = [
                                    'stock_in' => 'bg-green-100 text-green-700',
                                    'stock_out' => 'bg-red-100 text-red-700',
                                    'adjustment' => 'bg-amber-100 text-amber-700',
                                    'transfer' => 'bg-blue-100 text-blue-700',
                                ];

                                $typeDots = [
                                    'stock_in' => 'bg-green-500',
                                    'stock_out' => 'bg-red-500',
                                    'adjustment' => 'bg-amber-500',
                                    'transfer' => 'bg-blue-500',
                                ];
                            @endphp

                            <tr class="transition hover:bg-purple-50/40">

                                {{-- Reference --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-semibold text-purple-700">
                                        {{ data_get($movement, 'reference_number', '—') }}
                                    </span>
                                </td>

                                {{-- Product --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ data_get($movement, 'material.material_name', data_get($movement, 'product.product_name', 'Unknown Item')) }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ data_get($movement, 'material.material_code', data_get($movement, 'product.product_code', '—')) }}
                                    </div>
                                </td>

                                {{-- Movement Type --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $typeClasses[$type] ?? 'bg-gray-100 text-gray-700' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $typeDots[$type] ?? 'bg-gray-500' }}"></span>
                                        {{ $typeLabels[$type] ?? 'Unknown' }}
                                    </span>
                                </td>

                                {{-- Quantity --}}
                                <td
                                    class="whitespace-nowrap px-6 py-4 text-sm font-semibold {{ $type === 'stock_out' ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $type === 'stock_out' ? '-' : '+' }}{{ number_format((float) data_get($movement, 'quantity', 0), 2) }}
                                    <span class="text-xs font-normal text-gray-500">
                                        {{ data_get($movement, 'unit.abbreviation', 'units') }}
                                    </span>
                                </td>

                                {{-- Previous Stock --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ number_format((float) data_get($movement, 'previous_quantity', 0), 2) }}
                                </td>

                                {{-- New Stock --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900">
                                    {{ number_format((float) data_get($movement, 'new_quantity', 0), 2) }}
                                </td>

                                {{-- Date --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ data_get($movement, 'movement_date') ? \Illuminate\Support\Carbon::parse(data_get($movement, 'movement_date'))->format('d M Y') : '—' }}
                                </td>

                                {{-- Recorded By --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ data_get($movement, 'creator.name', '—') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-purple-100">
                                        <svg class="h-7 w-7 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7h12m0 0l-4-4m4 4l-4 4M16 17H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">
                                        No stock movements found
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Inventory transactions will appear here once stock movements are recorded.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if (method_exists($movements, 'links'))
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $movements->links() }}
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
                    Stock Movement Information
                </h3>
                <p class="mt-1 text-sm text-purple-800">
                    Stock movements provide an audit trail of inventory changes.
                    Every transaction should record the item, movement type, quantity,
                    previous stock, new stock, date, and responsible user.
                </p>
            </div>
        </div>

        {{-- Record Stock Movement Modal --}}
        <div x-cloak x-show="showRecordMovementModal" x-transition.opacity
            @keydown.escape.window="showRecordMovementModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/50 p-4">

            <div @click.away="showRecordMovementModal = false" x-transition
                class="my-8 w-full max-w-2xl rounded-xl bg-white shadow-xl">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            Record Stock Movement
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Enter the details of the inventory movement.
                        </p>
                    </div>

                    <button type="button" @click="showRecordMovementModal = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Form --}}
                <form @submit.prevent="showRecordMovementModal = false">

                    <div class="space-y-5 px-6 py-5">

                        {{-- Item Name and Item Code --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Item Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="item_name" required placeholder="Enter item name"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Item Code
                                </label>
                                <input type="text" name="item_code" placeholder="Enter item code"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                        </div>

                        {{-- Movement Type and Quantity --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Movement Type <span class="text-red-500">*</span>
                                </label>

                                <select name="movement_type" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                                    <option value="">Select Movement Type</option>
                                    <option value="stock_in">Stock In</option>
                                    <option value="stock_out">Stock Out</option>
                                    <option value="adjustment">Adjustment</option>
                                    <option value="transfer">Transfer</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Quantity <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="quantity" min="0.01" step="0.01" required
                                    placeholder="Enter quantity"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                        </div>

                        {{-- Reference Number and Date --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Reference Number
                                </label>
                                <input type="text" name="reference_number" placeholder="e.g. MOV-0001"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Movement Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="movement_date" required value="{{ date('Y-m-d') }}"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                            </div>

                        </div>

                        {{-- Notes --}}
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Notes
                            </label>
                            <textarea name="notes" rows="3" placeholder="Enter additional information..."
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></textarea>
                        </div>

                        {{-- Information --}}
                        <div class="flex items-start gap-2 rounded-lg bg-purple-50 p-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
                            </svg>
                            <p class="text-xs text-purple-800">
                                Previous stock and new stock quantities should be calculated
                                automatically when the movement is saved.
                            </p>
                        </div>

                    </div>

                    {{-- Modal Footer --}}
                    <div class="flex justify-end gap-3 border-t border-gray-200 px-6 py-4">

                        <button type="button" @click="showRecordMovementModal = false"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>

                        <button type="submit"
                            class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            Save Movement
                        </button>

                    </div>

                </form>
            </div>
        </div>

    </div>
@endsection
