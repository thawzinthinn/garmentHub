@extends('layouts.app')

@section('content')
    <div class="space-y-6" x-data="goodsReceivingPage()">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                    <x-icon name="package-check" class="h-6 w-6" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Goods Receiving</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Inspect supplier deliveries and confirm accepted materials.
                    </p>
                </div>
            </div>

            <button type="button" @click="showHistory = !showHistory"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                <x-icon name="history" class="h-4 w-4" />
                <span x-text="showHistory ? 'Hide History' : 'Receiving History'"></span>
            </button>
        </div>

        {{-- Information Notice --}}
        <div class="flex gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-900/20">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600 dark:text-blue-400" />
            <div>
                <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-300">
                    Manual receiving confirmation
                </h3>
                <p class="mt-1 text-sm text-blue-800 dark:text-blue-200">
                    Inspect delivered materials before confirming. Only accepted quantities
                    should be added to inventory.
                </p>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Deliveries</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white" x-text="orders.length"></h3>
                        <p class="mt-1 text-xs text-gray-500">All supplier deliveries</p>
                    </div>
                    <div class="rounded-xl bg-purple-100 p-3 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                        <x-icon name="package" class="h-6 w-6" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Receiving</p>
                        <h3 class="mt-2 text-2xl font-bold text-amber-600" x-text="countStatus('Pending')"></h3>
                        <p class="mt-1 text-xs text-gray-500">Awaiting inspection</p>
                    </div>
                    <div class="rounded-xl bg-amber-100 p-3 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                        <x-icon name="clock" class="h-6 w-6" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Partially Received</p>
                        <h3 class="mt-2 text-2xl font-bold text-blue-600" x-text="countStatus('Partially Received')"></h3>
                        <p class="mt-1 text-xs text-gray-500">Remaining quantities outstanding</p>
                    </div>
                    <div class="rounded-xl bg-blue-100 p-3 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                        <x-icon name="truck" class="h-6 w-6" />
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Received with Issues</p>
                        <h3 class="mt-2 text-2xl font-bold text-red-600" x-text="countStatus('Received with Issues')"></h3>
                        <p class="mt-1 text-xs text-gray-500">Deliveries with inspection issues</p>
                    </div>
                    <div class="rounded-xl bg-red-100 p-3 text-red-700 dark:bg-red-900/40 dark:text-red-300">
                        <x-icon name="alert-triangle" class="h-6 w-6" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Receiving History --}}
        <div x-show="showHistory" x-transition x-cloak
            class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Receiving History</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Previously confirmed deliveries.</p>
                </div>
                <button type="button" @click="showHistory = false"
                    class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            <th class="px-5 py-3">Receiving No.</th>
                            <th class="px-5 py-3">PO Number</th>
                            <th class="px-5 py-3">Supplier</th>
                            <th class="px-5 py-3">Received Date</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <template x-for="order in historyOrders()" :key="order.id">
                            <tr>
                                <td class="px-5 py-4 text-sm font-semibold text-purple-700 dark:text-purple-400"
                                    x-text="order.receivingNumber"></td>
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300" x-text="order.poNumber"></td>
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300" x-text="order.supplier"></td>
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300"
                                    x-text="order.receivedDate || '-'"></td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="statusClass(order.status)" x-text="order.status"></span>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="historyOrders().length === 0">
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                                No receiving history available.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Filters --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Search Deliveries</label>
                    <div class="relative">
                        <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input type="text" x-model="search" placeholder="Search PO number or supplier..."
                            class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-900 focus:border-purple-500 focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Receiving Status</label>
                    <select x-model="statusFilter"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-purple-500 focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Partially Received">Partially Received</option>
                        <option value="Received">Received</option>
                        <option value="Received with Issues">Received with Issues</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="button" @click="search = ''; statusFilter = ''"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                        <x-icon name="rotate-ccw" class="mr-1 inline h-4 w-4" />
                        Reset Filters
                    </button>
                </div>
            </div>
        </div>

        {{-- Supplier Deliveries --}}
        <div
            class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div
                class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Supplier Deliveries</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Deliveries awaiting inspection and previously received orders.
                    </p>
                </div>
                <span
                    class="inline-flex w-fit items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                    <span x-text="filteredOrders().length"></span>&nbsp;deliveries
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr
                            class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <th class="px-5 py-3">Purchase Order</th>
                            <th class="px-5 py-3">Supplier</th>
                            <th class="px-5 py-3">Delivery Date</th>
                            <th class="px-5 py-3">Items</th>
                            <th class="px-5 py-3">Ordered Qty</th>
                            <th class="px-5 py-3">Accepted Qty</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <template x-for="order in filteredOrders()" :key="order.id">
                            <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-sm font-semibold text-purple-700 dark:text-purple-400"
                                        x-text="order.poNumber"></p>
                                    <p class="mt-1 text-xs text-gray-500" x-text="order.receivingNumber"></p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 dark:text-gray-300"
                                    x-text="order.supplier"></td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-400"
                                    x-text="order.deliveryDate"></td>
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300"
                                    x-text="order.items.length + ' items'"></td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 dark:text-gray-300"
                                    x-text="formatQuantity(totalQuantity(order, 'ordered'))"></td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-green-700 dark:text-green-400"
                                    x-text="formatQuantity(totalQuantity(order, 'received'))"></td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="statusClass(order.status)" x-text="order.status"></span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <button type="button" @click="openReceiving(order)"
                                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition"
                                        :class="canReceive(order) ? 'bg-purple-600 hover:bg-purple-700' :
                                            'bg-gray-500 hover:bg-gray-600'">
                                        <x-icon name="clipboard-check" class="h-4 w-4" />
                                        <span x-text="canReceive(order) ? 'Receive Goods' : 'View Details'"></span>
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredOrders().length === 0">
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-700">
                                    <x-icon name="package-search" class="h-7 w-7" />
                                </div>
                                <h3 class="mt-3 text-sm font-semibold text-gray-900 dark:text-white">No deliveries found
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Supplier deliveries will appear here when they are ready for receiving.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-3 text-xs text-gray-500 dark:border-gray-700 dark:text-gray-400">
                Showing <span x-text="filteredOrders().length"></span> deliveries
            </div>
        </div>

        {{-- Compact Receive Goods Modal --}}
        <div x-show="showReceiveModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-3 sm:p-5"
            @keydown.escape.window="closeReceiving()">

            <div @click.outside="closeReceiving()"
                class="flex max-h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl dark:bg-gray-800">

                {{-- Modal Header --}}
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-200 px-5 py-3.5 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <div
                            class="rounded-lg bg-purple-100 p-2 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                            <x-icon name="clipboard-check" class="h-5 w-5" />
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white"
                                x-text="canReceive(selectedOrder) ? 'Receive Goods' : 'Receiving Details'"></h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Inspect delivery quantities and record accepted goods.
                            </p>
                        </div>
                    </div>

                    <button type="button" @click="closeReceiving()"
                        class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Modal Body --}}
                <div x-show="selectedOrder" class="min-h-0 flex-1 space-y-4 overflow-y-auto p-4 sm:p-5">

                    {{-- Order Information --}}
                    <div class="grid grid-cols-2 gap-3 rounded-lg bg-gray-50 p-3 sm:grid-cols-4 dark:bg-gray-900/50">
                        <div>
                            <p class="text-xs text-gray-500">Purchase Order</p>
                            <p class="mt-1 text-sm font-semibold text-purple-700 dark:text-purple-400"
                                x-text="selectedOrder?.poNumber"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Supplier</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white"
                                x-text="selectedOrder?.supplier"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Delivery Date</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white"
                                x-text="selectedOrder?.deliveryDate"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Status</p>
                            <span class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-medium"
                                :class="statusClass(selectedOrder?.status)" x-text="selectedOrder?.status"></span>
                        </div>
                    </div>

                    {{-- Material Inspection --}}
                    <div>
                        <div class="mb-2">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Material Inspection</h3>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                Enter delivered, accepted and rejected quantities.
                            </p>
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-[760px] w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/50">
                                    <tr class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                                        <th class="px-3 py-2.5">Material</th>
                                        <th class="px-3 py-2.5">Ordered</th>
                                        <th class="px-3 py-2.5">Received</th>
                                        <th class="px-3 py-2.5">Remaining</th>
                                        <th class="px-3 py-2.5">Delivered</th>
                                        <th class="px-3 py-2.5">Accepted</th>
                                        <th class="px-3 py-2.5">Rejected</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                    <template x-for="item in (selectedOrder?.items || [])" :key="item.id">
                                        <tr>
                                            <td class="px-3 py-3">
                                                <p class="text-xs font-semibold text-gray-900 dark:text-white"
                                                    x-text="item.name"></p>
                                                <p class="mt-0.5 text-[11px] text-gray-500" x-text="item.code"></p>
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-3 py-3 text-xs text-gray-700 dark:text-gray-300">
                                                <span x-text="formatQuantity(item.ordered)"></span>
                                                <span x-text="item.unit"></span>
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-3 py-3 text-xs text-gray-700 dark:text-gray-300">
                                                <span x-text="formatQuantity(item.previouslyReceived)"></span>
                                                <span x-text="item.unit"></span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-xs font-semibold text-blue-600">
                                                <span x-text="formatQuantity(item.remaining)"></span>
                                                <span x-text="item.unit"></span>
                                            </td>
                                            <td class="px-3 py-3">
                                                <input type="number" min="0" :max="item.remaining"
                                                    step="0.01" x-model.number="item.deliveredNow"
                                                    :disabled="!canReceive(selectedOrder)" @input="syncQuantities(item)"
                                                    class="w-20 rounded-md border border-gray-300 px-2 py-1.5 text-xs focus:border-purple-500 focus:ring-purple-500 disabled:bg-gray-100 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                            </td>
                                            <td class="px-3 py-3">
                                                <input type="number" min="0" step="0.01"
                                                    x-model.number="item.accepted" :disabled="!canReceive(selectedOrder)"
                                                    class="w-20 rounded-md border border-green-300 px-2 py-1.5 text-xs focus:border-green-500 focus:ring-green-500 disabled:bg-gray-100 dark:border-green-700 dark:bg-gray-900 dark:text-white">
                                            </td>
                                            <td class="px-3 py-3">
                                                <input type="number" min="0" step="0.01"
                                                    x-model.number="item.rejected" :disabled="!canReceive(selectedOrder)"
                                                    class="w-20 rounded-md border border-red-300 px-2 py-1.5 text-xs focus:border-red-500 focus:ring-red-500 disabled:bg-gray-100 dark:border-red-700 dark:bg-gray-900 dark:text-white">
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <p class="mt-2 text-[11px] text-gray-500 dark:text-gray-400">
                            Accepted quantity + rejected quantity must equal delivered quantity.
                        </p>
                    </div>

                    {{-- Inspection Details --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Inspection Result
                            </label>
                            <select x-model="inspectionResult" :disabled="!canReceive(selectedOrder)"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                <option value="Passed">Passed</option>
                                <option value="Passed with Issues">Passed with Issues</option>
                                <option value="Failed">Failed</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Receiving Date
                            </label>
                            <input type="date" x-model="receivingDate" :disabled="!canReceive(selectedOrder)"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium text-gray-700 dark:text-gray-300">
                                Inspection Notes
                            </label>
                            <textarea rows="2" x-model="inspectionNotes" :disabled="!canReceive(selectedOrder)"
                                placeholder="Describe damaged materials, missing items or other observations..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                        </div>
                    </div>

                    {{-- Quantity Summary --}}
                    <div class="grid grid-cols-3 gap-2">
                        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                            <p class="text-[11px] text-gray-500">Delivered</p>
                            <p class="mt-1 text-lg font-bold text-gray-900 dark:text-white"
                                x-text="formatQuantity(modalTotal('deliveredNow'))"></p>
                        </div>
                        <div
                            class="rounded-lg border border-green-200 bg-green-50 p-3 dark:border-green-900 dark:bg-green-900/20">
                            <p class="text-[11px] text-green-700 dark:text-green-400">Accepted</p>
                            <p class="mt-1 text-lg font-bold text-green-700 dark:text-green-400"
                                x-text="formatQuantity(modalTotal('accepted'))"></p>
                        </div>
                        <div class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-900 dark:bg-red-900/20">
                            <p class="text-[11px] text-red-700 dark:text-red-400">Rejected</p>
                            <p class="mt-1 text-lg font-bold text-red-700 dark:text-red-400"
                                x-text="formatQuantity(modalTotal('rejected'))"></p>
                        </div>
                    </div>

                    {{-- Read-only Notice --}}
                    <div x-show="selectedOrder && !canReceive(selectedOrder)"
                        class="rounded-lg border border-green-200 bg-green-50 p-3 text-xs text-green-800 dark:border-green-900 dark:bg-green-900/20 dark:text-green-300">
                        <div class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4" />
                            <span>This delivery has been fully received. You are viewing its details.</span>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div
                    class="flex shrink-0 flex-col-reverse justify-end gap-2 border-t border-gray-200 bg-gray-50 px-5 py-3 sm:flex-row dark:border-gray-700 dark:bg-gray-800">
                    <button type="button" @click="closeReceiving()"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Close
                    </button>

                    <button type="button" x-show="selectedOrder && canReceive(selectedOrder)"
                        @click="confirmReceiving()"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-700">
                        <x-icon name="check-circle" class="h-4 w-4" />
                        Confirm Receiving
                    </button>
                </div>
            </div>
        </div>

        {{-- Notification --}}
        <div x-show="notification.show" x-transition x-cloak
            class="fixed bottom-5 right-5 z-[60] flex max-w-sm items-start gap-3 rounded-xl bg-gray-900 px-5 py-4 text-sm text-white shadow-xl">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0" />
            <span x-text="notification.message"></span>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function goodsReceivingPage() {
            return {
                showHistory: false,
                showReceiveModal: false,
                search: '',
                statusFilter: '',
                selectedOrder: null,

                inspectionResult: 'Passed',
                inspectionNotes: '',
                receivingDate: new Date().toISOString().slice(0, 10),

                notification: {
                    show: false,
                    message: '',
                },

                // Two demo deliveries
                orders: [{
                        id: 1,
                        poNumber: 'PO-2026-001',
                        receivingNumber: 'GRN-2026-001',
                        supplier: 'Golden Textile Supplier',
                        deliveryDate: '2026-12-10',
                        receivedDate: null,
                        status: 'Pending',
                        items: [{
                                id: 101,
                                name: 'Cotton Fabric',
                                code: 'MAT-001',
                                unit: 'Meter',
                                ordered: 100,
                                previouslyReceived: 0,
                                remaining: 100,
                                deliveredNow: 0,
                                accepted: 0,
                                rejected: 0,
                            },
                            {
                                id: 102,
                                name: 'Polyester Thread',
                                code: 'MAT-002',
                                unit: 'Roll',
                                ordered: 50,
                                previouslyReceived: 0,
                                remaining: 50,
                                deliveredNow: 0,
                                accepted: 0,
                                rejected: 0,
                            },
                        ],
                    },
                    {
                        id: 2,
                        poNumber: 'PO-2026-002',
                        receivingNumber: 'GRN-2026-002',
                        supplier: 'Myanmar Fabric Trading',
                        deliveryDate: '2026-12-09',
                        receivedDate: '2026-12-09',
                        status: 'Partially Received',
                        items: [{
                                id: 201,
                                name: 'Denim Fabric',
                                code: 'MAT-003',
                                unit: 'Meter',
                                ordered: 200,
                                previouslyReceived: 80,
                                remaining: 120,
                                deliveredNow: 0,
                                accepted: 0,
                                rejected: 0,
                            },
                            {
                                id: 202,
                                name: 'Sewing Thread',
                                code: 'MAT-004',
                                unit: 'Roll',
                                ordered: 100,
                                previouslyReceived: 40,
                                remaining: 60,
                                deliveredNow: 0,
                                accepted: 0,
                                rejected: 0,
                            },
                        ],
                    },
                ],

                filteredOrders() {
                    const term = this.search.toLowerCase().trim();

                    return this.orders.filter(order => {
                        const matchesSearch =
                            order.poNumber.toLowerCase().includes(term) ||
                            order.supplier.toLowerCase().includes(term) ||
                            order.receivingNumber.toLowerCase().includes(term);

                        const matchesStatus = !this.statusFilter || order.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                historyOrders() {
                    return this.orders.filter(order => order.status !== 'Pending');
                },

                countStatus(status) {
                    return this.orders.filter(order => order.status === status).length;
                },

                totalQuantity(order, field) {
                    return order.items.reduce((total, item) => {
                        const value = field === 'ordered' ?
                            item.ordered :
                            item.previouslyReceived;

                        return total + Number(value || 0);
                    }, 0);
                },

                modalTotal(field) {
                    if (!this.selectedOrder) return 0;

                    return this.selectedOrder.items.reduce((total, item) => {
                        return total + Number(item[field] || 0);
                    }, 0);
                },

                formatQuantity(value) {
                    return Number(value || 0).toLocaleString(undefined, {
                        maximumFractionDigits: 2,
                    });
                },

                statusClass(status) {
                    const classes = {
                        'Pending': 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                        'Partially Received': 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                        'Received': 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                        'Received with Issues': 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                    };

                    return classes[status] || 'bg-gray-100 text-gray-700';
                },

                canReceive(order) {
                    if (!order) return false;

                    return order.items.some(item =>
                        Number(item.remaining || 0) > 0
                    );
                },

                openReceiving(order) {
                    this.selectedOrder = JSON.parse(JSON.stringify(order));
                    this.inspectionResult = 'Passed';
                    this.inspectionNotes = '';
                    this.receivingDate = new Date().toISOString().slice(0, 10);
                    this.showReceiveModal = true;
                },

                closeReceiving() {
                    this.showReceiveModal = false;
                    this.selectedOrder = null;
                },

                syncQuantities(item) {
                    let delivered = Number(item.deliveredNow || 0);

                    if (delivered < 0) delivered = 0;

                    if (delivered > Number(item.remaining || 0)) {
                        delivered = Number(item.remaining || 0);
                    }

                    item.deliveredNow = delivered;
                    item.accepted = delivered;
                    item.rejected = 0;
                },

                confirmReceiving() {
                    if (!this.selectedOrder) return;

                    if (!this.canReceive(this.selectedOrder)) {
                        this.notify('This delivery has already been fully received.');
                        return;
                    }

                    // Validate quantities
                    for (const item of this.selectedOrder.items) {
                        const delivered = Number(item.deliveredNow || 0);
                        const accepted = Number(item.accepted || 0);
                        const rejected = Number(item.rejected || 0);
                        const remaining = Number(item.remaining || 0);

                        if (
                            delivered < 0 ||
                            accepted < 0 ||
                            rejected < 0 ||
                            accepted > delivered ||
                            rejected > delivered ||
                            delivered > remaining ||
                            Math.abs(accepted + rejected - delivered) > 0.000001
                        ) {
                            this.notify('Please check the delivered, accepted and rejected quantities.');
                            return;
                        }
                    }

                    if (this.modalTotal('deliveredNow') <= 0) {
                        this.notify('Please enter at least one delivered quantity.');
                        return;
                    }

                    const originalOrder = this.orders.find(order =>
                        order.id === this.selectedOrder.id
                    );

                    if (!originalOrder) return;

                    const hasRejectedItems = this.selectedOrder.items.some(item =>
                        Number(item.rejected || 0) > 0
                    );

                    // Update demo receiving quantities
                    this.selectedOrder.items.forEach(item => {
                        const originalItem = originalOrder.items.find(row =>
                            row.id === item.id
                        );

                        if (!originalItem) return;

                        originalItem.previouslyReceived =
                            Number(originalItem.previouslyReceived || 0) +
                            Number(item.accepted || 0);

                        // Rejected quantity remains outstanding.
                        originalItem.remaining = Math.max(
                            0,
                            Number(originalItem.ordered || 0) -
                            Number(originalItem.previouslyReceived || 0)
                        );

                        originalItem.deliveredNow = 0;
                        originalItem.accepted = 0;
                        originalItem.rejected = 0;
                    });

                    const allCompleted = originalOrder.items.every(item =>
                        Number(item.remaining || 0) <= 0
                    );

                    const hasIssues =
                        this.inspectionResult !== 'Passed' ||
                        hasRejectedItems;

                    if (allCompleted) {
                        originalOrder.status = hasIssues ?
                            'Received with Issues' :
                            'Received';
                    } else {
                        originalOrder.status = hasIssues ?
                            'Received with Issues' :
                            'Partially Received';
                    }

                    originalOrder.receivedDate = this.receivingDate;

                    this.notify(
                        allCompleted ?
                        'Receiving completed successfully.' :
                        'Receiving confirmed. Remaining quantities are still outstanding.'
                    );

                    this.closeReceiving();
                },

                notify(message) {
                    this.notification.message = message;
                    this.notification.show = true;

                    setTimeout(() => {
                        this.notification.show = false;
                    }, 3500);
                },
            };
        }
    </script>
@endsection
