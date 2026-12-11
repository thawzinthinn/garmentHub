@extends('layouts.app')

@section('content')
    @php
        $purchaseOrders = collect($orders ?? [])
            ->map(function ($order) {
                $items = collect(data_get($order, 'items', []))
                    ->map(function ($item) {
                        return [
                            'name' =>
                                data_get($item, 'material_name') ??
                                (data_get($item, 'item_name') ?? (data_get($item, 'name') ?? 'Material')),
                            'code' => data_get($item, 'material_code') ?? (data_get($item, 'item_code') ?? ''),
                            'quantity' => data_get($item, 'quantity', 0),
                            'unit' => data_get($item, 'unit.abbreviation') ?? (data_get($item, 'unit.name') ?? ''),
                            'unit_price' => data_get($item, 'unit_price', 0),
                            'subtotal' => data_get($item, 'subtotal', 0),
                        ];
                    })
                    ->values();

                $paymentHistory = collect(data_get($order, 'payment_history', []))
                    ->map(function ($payment) {
                        return [
                            'id' => data_get($payment, 'id'),
                            'amount' => data_get($payment, 'amount', 0),
                            'date' => data_get($payment, 'date') ?? data_get($payment, 'payment_date'),
                            'method' =>
                                data_get($payment, 'method') ??
                                (data_get($payment, 'payment_method') ?? 'Not specified'),
                            'reference' =>
                                data_get($payment, 'reference') ?? (data_get($payment, 'transaction_reference') ?? '—'),
                            'status' =>
                                data_get($payment, 'status') ?? (data_get($payment, 'status_label') ?? 'Pending'),
                            'receipt' => data_get($payment, 'receipt'),
                            'verified_at' => data_get($payment, 'verified_at'),
                            'buyer_note' => data_get($payment, 'buyer_note'),
                            'supplier_note' => data_get($payment, 'supplier_note'),
                        ];
                    })
                    ->values();

                return [
                    'id' => data_get($order, 'id'),
                    'ref' =>
                        data_get($order, 'po_number') ??
                        (data_get($order, 'purchase_order_number') ?? (data_get($order, 'order_number') ?? 'N/A')),
                    'rfq_ref' => data_get($order, 'rfq_number') ?? (data_get($order, 'rfq_ref') ?? '—'),
                    'supplier' =>
                        data_get($order, 'supplier_name') ??
                        (data_get($order, 'supplier.supplier_name') ??
                            (data_get($order, 'supplier.name') ?? 'Unknown Supplier')),
                    'date' => data_get($order, 'order_date') ?? data_get($order, 'created_at'),
                    'delivery_date' => data_get($order, 'expected_delivery_date') ?? data_get($order, 'required_date'),
                    'amount' => (float) data_get($order, 'total_amount', 0),
                    'status' =>
                        data_get($order, 'status_label') ??
                        (data_get($order, 'status.name') ?? (data_get($order, 'status') ?? 'Pending')),
                    'items' => $items->all(),
                    'notes' => data_get($order, 'notes'),
                    'delivery_address' =>
                        data_get($order, 'delivery_address') ??
                        (data_get($order, 'shipping_address') ?? 'Not specified'),
                    'payment_terms' => data_get($order, 'payment_terms') ?? 'Not specified',
                    'payment_status' => data_get($order, 'payment_status') ?? 'Pending',
                    'payment_instructions_status' => data_get($order, 'payment_instructions_status') ?? 'Not Provided',
                    'accepted_payment_methods' => data_get($order, 'accepted_payment_methods', []),
                    'payment_method_details' => data_get($order, 'payment_method_details', []),
                    'supplier_note' => data_get($order, 'supplier_note'),
                    'payment_history' => $paymentHistory->all(),
                    'supplier_response' => data_get($order, 'supplier_response'),
                ];
            })
            ->values();

        $totalOrders = $purchaseOrders->count();
        $awaitingOrders = $purchaseOrders->where('status', 'Awaiting Confirmation')->count();

        $fulfillmentStatuses = ['Confirmed', 'Processing', 'Ready to Ship', 'Shipped'];

        $fulfillmentOrders = $purchaseOrders
            ->filter(fn($order) => in_array($order['status'], $fulfillmentStatuses))
            ->count();

        $deliveredOrders = $purchaseOrders->where('status', 'Delivered')->count();
    @endphp

    <div class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6" x-data="employerPurchaseOrders(@js($purchaseOrders))">
        <!-- PAGE HEADER -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Purchase Orders</h1>
                <p class="mt-1 text-sm text-slate-500">
                    View purchase orders created by your Business Owner and track their progress.
                </p>
            </div>

            <div
                class="inline-flex w-fit items-center gap-2 rounded-xl border border-violet-100 bg-violet-50 px-4 py-2.5 text-sm font-medium text-violet-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                View Only
            </div>
        </div>

        <!-- INFORMATION NOTICE -->
        <div class="flex gap-3 rounded-2xl border border-violet-100 bg-violet-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="text-sm font-semibold text-violet-900">Purchase Order Information</p>
                <p class="mt-1 text-sm leading-6 text-violet-800">
                    You can view purchase orders belonging to your business, check supplier information,
                    review payment instructions and monitor delivery progress. Only the Business Owner
                    can create or manage purchase orders.
                </p>
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <div class="rounded-xl bg-violet-50 p-2.5 text-violet-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ number_format($totalOrders) }}</p>
                <p class="mt-1 text-xs text-slate-400">All purchase orders</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Awaiting Confirmation</p>
                    <div class="rounded-xl bg-amber-50 p-2.5 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-amber-600">{{ number_format($awaitingOrders) }}</p>
                <p class="mt-1 text-xs text-slate-400">Waiting for supplier response</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">In Fulfillment</p>
                    <div class="rounded-xl bg-blue-50 p-2.5 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h13v11H3zM16 10h3l3 3v5h-6zM7.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm11 0a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-blue-600">{{ number_format($fulfillmentOrders) }}</p>
                <p class="mt-1 text-xs text-slate-400">Confirmed and being processed</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Delivered</p>
                    <div class="rounded-xl bg-green-50 p-2.5 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-green-600">{{ number_format($deliveredOrders) }}</p>
                <p class="mt-1 text-xs text-slate-400">Successfully delivered orders</p>
            </div>
        </div>

        <!-- PURCHASE ORDER TABLE -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- TABLE HEADER -->
            <div class="border-b border-slate-100 px-5 py-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Purchase Order List</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Purchase orders shared by your Business Owner.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        <span x-text="filteredOrders.length"></span> Orders
                    </span>
                </div>

                <!-- SEARCH AND FILTERS -->
                <div class="mt-5 grid gap-3 md:grid-cols-2">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z" />
                        </svg>
                        <input type="search" x-model="search" placeholder="Search PO number or supplier..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                    </div>

                    <select x-model="statusFilter"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                        <option value="All">All Order Statuses</option>
                        <option value="Awaiting Confirmation">Awaiting Confirmation</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Processing">Processing</option>
                        <option value="Ready to Ship">Ready to Ship</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Purchase Order</th>
                            <th class="px-5 py-4 font-semibold">Supplier</th>
                            <th class="px-5 py-4 font-semibold">Order Date</th>
                            <th class="px-5 py-4 font-semibold">Expected Delivery</th>
                            <th class="px-5 py-4 font-semibold">Total Amount</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="order in filteredOrders" :key="order.id">
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-violet-700" x-text="order.ref"></p>
                                    <p class="mt-1 text-xs text-slate-400" x-text="order.rfq_ref"></p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800" x-text="order.supplier"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600" x-text="formatDate(order.date)">
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                    x-text="formatDate(order.delivery_date)"></td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900"
                                    x-text="formatMoney(order.amount)"></td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset"
                                        :class="statusClass(order.status)" x-text="order.status">
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <button type="button" @click="openDetails(order)"
                                        class="inline-flex items-center gap-2 rounded-lg border border-violet-200 bg-white px-3 py-2 text-xs font-semibold text-violet-700 transition hover:bg-violet-50">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <!-- EMPTY FILTER RESULT -->
                        <tr x-show="filteredOrders.length === 0">
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 font-semibold text-slate-800">No purchase orders found</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    No orders match your search or selected status.
                                </p>
                                <button type="button" @click="search = ''; statusFilter = 'All'"
                                    class="mt-4 text-sm font-semibold text-violet-700 hover:text-violet-900">
                                    Clear filters
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- TABLE FOOTER -->
            <div class="border-t border-slate-100 bg-slate-50 px-5 py-3">
                <p class="text-xs text-slate-500">
                    Showing <span class="font-semibold text-slate-700" x-text="filteredOrders.length"></span>
                    of <span class="font-semibold text-slate-700" x-text="orders.length"></span> purchase orders
                </p>
            </div>
        </div>

        <!-- ORDER DETAILS MODAL -->
        <div x-show="detailsOpen" x-transition.opacity @click.self="closeDetails()"
            @keydown.escape.window="if (detailsOpen) closeDetails()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" style="display:none"
            role="dialog" aria-modal="true" aria-label="Purchase Order Details">
            <div x-show="detailsOpen" x-transition
                class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <!-- MODAL HEADER -->
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Purchase Order Details</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                    </div>

                    <button type="button" @click="closeDetails()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close">
                        ✕
                    </button>
                </div>

                <div x-show="selectedOrder" class="space-y-6 p-6">
                    <!-- STATUS AND TOTAL -->
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Order Status</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset"
                                :class="statusClass(selectedOrder?.status)" x-text="selectedOrder?.status">
                            </span>
                        </div>

                        <div class="text-right">
                            <p class="text-xs text-slate-400">Order Total</p>
                            <p class="mt-1 text-xl font-bold text-slate-900" x-text="formatMoney(selectedOrder?.amount)">
                            </p>
                        </div>
                    </div>

                    <!-- ORDER INFORMATION -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Order Information</h3>

                        <div class="grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">PO Reference</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedOrder?.ref"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">RFQ Reference</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedOrder?.rfq_ref"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Supplier</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedOrder?.supplier"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Order Date</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800"
                                    x-text="formatDate(selectedOrder?.date)">
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Expected Delivery</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800"
                                    x-text="formatDate(selectedOrder?.delivery_date)">
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Payment Terms</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800"
                                    x-text="selectedOrder?.payment_terms || 'Not specified'">
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- MATERIAL AND DELIVERY -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Material and Delivery</h3>

                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[500px] text-left text-sm">
                                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                        <tr>
                                            <th class="px-4 py-3">Material</th>
                                            <th class="px-4 py-3">Quantity</th>
                                            <th class="px-4 py-3">Unit Price</th>
                                            <th class="px-4 py-3">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="(item, index) in (selectedOrder?.items || [])"
                                            :key="index">
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <p class="font-medium text-slate-800" x-text="item.name"></p>
                                                    <p class="mt-1 text-xs text-slate-400" x-show="item.code"
                                                        x-text="item.code">
                                                    </p>
                                                </td>

                                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                                    <span x-text="item.quantity"></span>
                                                    <span x-text="item.unit"></span>
                                                </td>

                                                <td class="whitespace-nowrap px-4 py-3 text-slate-600"
                                                    x-text="formatMoney(item.unit_price)">
                                                </td>

                                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800"
                                                    x-text="formatMoney(item.subtotal)">
                                                </td>
                                            </tr>
                                        </template>

                                        <tr x-show="!selectedOrder?.items?.length">
                                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">
                                                No item details available.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 p-4">
                            <p class="text-xs text-slate-500">Delivery Address</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-800"
                                x-text="selectedOrder?.delivery_address || 'Not specified'">
                            </p>
                        </div>
                    </section>

                    <!-- PAYMENT SUMMARY -->
                    <section>
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-slate-900">Payment Summary</h3>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="paymentSummaryClass(getPaymentStatus(selectedOrder))"
                                x-text="getPaymentStatus(selectedOrder)">
                            </span>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-xs text-slate-500">Order Total</p>
                                <p class="mt-2 font-bold text-slate-900" x-text="formatMoney(selectedOrder?.amount)">
                                </p>
                            </div>

                            <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                                <p class="text-xs text-green-700">Verified Paid</p>
                                <p class="mt-2 font-bold text-green-800"
                                    x-text="formatMoney(getPaidAmount(selectedOrder))">
                                </p>
                            </div>

                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                <p class="text-xs text-amber-700">Remaining Balance</p>
                                <p class="mt-2 font-bold text-amber-800"
                                    x-text="formatMoney(getRemainingBalance(selectedOrder))">
                                </p>
                            </div>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            Only verified payments reduce the outstanding balance.
                        </p>
                    </section>

                    <!-- PAYMENT INSTRUCTIONS - READ ONLY -->
                    <section class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Payment Instructions from Supplier
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Payment methods shared with your Business Owner.
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="selectedOrder?.payment_instructions_status === 'Sent' ?
                                    'bg-green-50 text-green-700' :
                                    'bg-amber-50 text-amber-700'"
                                x-text="selectedOrder?.payment_instructions_status || 'Not Provided'">
                            </span>
                        </div>

                        <div x-show="selectedOrder?.payment_instructions_status === 'Sent'" class="mt-4 space-y-3">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="method in (selectedOrder?.accepted_payment_methods || [])"
                                    :key="method">
                                    <span
                                        class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700"
                                        x-text="method">
                                    </span>
                                </template>
                            </div>

                            <div class="grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Bank</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.bank_name || '—'">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Account Name</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.account_name || '—'">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Account Number</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.account_number || '—'">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('KBZPay')">
                                    <p class="text-xs text-slate-500">KBZPay Number</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.kpay_phone || '—'">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('WavePay')">
                                    <p class="text-xs text-slate-500">WavePay Number</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.wavepay_phone || '—'">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Other Mobile Wallet')">
                                    <p class="text-xs text-slate-500"
                                        x-text="selectedOrder?.payment_method_details?.other_method_name || 'Other Wallet'">
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="(selectedOrder?.payment_method_details?.other_payment_account || '—') + ' · ' + (selectedOrder?.payment_method_details?.other_payment_phone || '—')">
                                    </p>
                                </div>

                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Cash on Delivery')">
                                    <p class="text-xs text-slate-500">Cash on Delivery</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800"
                                        x-text="selectedOrder?.payment_method_details?.cash_note || 'Pay when goods are delivered.'">
                                    </p>
                                </div>

                                <div class="sm:col-span-2" x-show="selectedOrder?.supplier_note">
                                    <p class="text-xs text-slate-500">Supplier Note</p>
                                    <p class="mt-1 text-sm leading-6 text-slate-800"
                                        x-text="selectedOrder?.supplier_note">
                                    </p>
                                </div>

                                <div class="sm:col-span-2" x-show="selectedOrder?.payment_method_details?.qr_file">
                                    <p class="text-xs text-slate-500">Payment QR Code</p>
                                    <p class="mt-1 break-all text-sm font-medium text-violet-700"
                                        x-text="selectedOrder?.payment_method_details?.qr_file">
                                    </p>

                                    <img x-show="selectedOrder?.payment_method_details?.qr_preview"
                                        :src="selectedOrder?.payment_method_details?.qr_preview"
                                        alt="Supplier payment QR code"
                                        class="mt-3 h-40 w-40 rounded-lg border border-slate-200 bg-white object-contain p-2">
                                </div>
                            </div>
                        </div>

                        <div x-show="selectedOrder?.payment_instructions_status !== 'Sent'"
                            class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">
                            Payment instructions have not been provided for this order.
                        </div>
                    </section>

                    <!-- PAYMENT CONFIRMATION HISTORY - READ ONLY -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">
                            Payment Confirmation History
                        </h3>

                        <div x-show="!selectedOrder?.payment_history?.length"
                            class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                            No payment confirmations are available for this order.
                        </div>

                        <div x-show="selectedOrder?.payment_history?.length" class="space-y-3">
                            <template x-for="payment in (selectedOrder?.payment_history || [])" :key="payment.id">
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <p class="font-bold text-slate-900" x-text="formatMoney(payment.amount)">
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500"
                                                x-text="'Payment date: ' + formatDate(payment.date)">
                                            </p>
                                        </div>

                                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                            :class="paymentStatusClass(payment.status)" x-text="payment.status">
                                        </span>
                                    </div>

                                    <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                        <div>
                                            <p class="text-xs text-slate-500">Payment Method</p>
                                            <p class="mt-1 font-medium text-slate-800" x-text="payment.method"></p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">Transaction Reference</p>
                                            <p class="mt-1 break-all font-medium text-slate-800"
                                                x-text="payment.reference">
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">Receipt</p>
                                            <p class="mt-1 break-all font-medium text-violet-700"
                                                x-text="payment.receipt || 'No receipt provided'">
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">Verification Date</p>
                                            <p class="mt-1 font-medium text-slate-800"
                                                x-text="payment.verified_at ? formatDate(payment.verified_at) : 'Not verified yet'">
                                            </p>
                                        </div>
                                    </div>

                                    <p x-show="payment.buyer_note"
                                        class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700"
                                        x-text="payment.buyer_note">
                                    </p>

                                    <p x-show="payment.supplier_note"
                                        class="mt-2 rounded-lg bg-violet-50 p-3 text-sm text-violet-900"
                                        x-text="payment.supplier_note">
                                    </p>
                                </div>
                            </template>
                        </div>
                    </section>

                    <!-- BUYER NOTES -->
                    <section x-show="selectedOrder?.notes">
                        <h3 class="mb-2 text-sm font-semibold text-slate-900">Order Notes</h3>
                        <p class="whitespace-pre-line rounded-xl border border-slate-200 p-4 text-sm leading-6 text-slate-600"
                            x-text="selectedOrder?.notes">
                        </p>
                    </section>

                    <!-- SUPPLIER RESPONSE -->
                    <section x-show="selectedOrder?.supplier_response">
                        <h3 class="mb-2 text-sm font-semibold text-slate-900">Supplier Response</h3>
                        <p class="whitespace-pre-line rounded-xl border border-violet-100 bg-violet-50 p-4 text-sm leading-6 text-violet-900"
                            x-text="selectedOrder?.supplier_response">
                        </p>
                    </section>
                </div>

                <!-- MODAL FOOTER -->
                <div class="flex justify-end border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <button type="button" @click="closeDetails()"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ALPINE COMPONENT -->
    <script>
        function employerPurchaseOrders(initialOrders) {
            return {
                orders: Array.isArray(initialOrders) ? initialOrders : [],
                search: '',
                statusFilter: 'All',
                detailsOpen: false,
                selectedOrder: null,

                get filteredOrders() {
                    const term = this.search.trim().toLowerCase();

                    return this.orders.filter(order => {
                        const matchesSearch = !term ||
                            String(order.ref || '').toLowerCase().includes(term) ||
                            String(order.supplier || '').toLowerCase().includes(term) ||
                            String(order.rfq_ref || '').toLowerCase().includes(term);

                        const matchesStatus =
                            this.statusFilter === 'All' ||
                            order.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                openDetails(order) {
                    this.selectedOrder = order;
                    this.detailsOpen = true;
                },

                closeDetails() {
                    this.detailsOpen = false;
                    this.selectedOrder = null;
                },

                formatMoney(value) {
                    const amount = Number(value || 0);

                    return new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(amount) + ' MMK';
                },

                formatDate(value) {
                    if (!value) {
                        return 'Not specified';
                    }

                    const date = new Date(value);

                    if (Number.isNaN(date.getTime())) {
                        return value;
                    }

                    return new Intl.DateTimeFormat('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }).format(date);
                },

                statusClass(status) {
                    const classes = {
                        'Awaiting Confirmation': 'bg-amber-50 text-amber-700 ring-amber-200',
                        'Pending': 'bg-amber-50 text-amber-700 ring-amber-200',
                        'Confirmed': 'bg-blue-50 text-blue-700 ring-blue-200',
                        'Processing': 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                        'Ready to Ship': 'bg-purple-50 text-purple-700 ring-purple-200',
                        'Shipped': 'bg-cyan-50 text-cyan-700 ring-cyan-200',
                        'Delivered': 'bg-green-50 text-green-700 ring-green-200',
                        'Completed': 'bg-green-50 text-green-700 ring-green-200',
                        'Rejected': 'bg-red-50 text-red-700 ring-red-200',
                        'Cancelled': 'bg-slate-100 text-slate-600 ring-slate-200',
                    };

                    return classes[status] || 'bg-slate-100 text-slate-600 ring-slate-200';
                },

                paymentStatusClass(status) {
                    const classes = {
                        'Verified': 'bg-green-50 text-green-700 ring-green-200',
                        'Paid': 'bg-green-50 text-green-700 ring-green-200',
                        'Partially Paid': 'bg-blue-50 text-blue-700 ring-blue-200',
                        'Under Review': 'bg-amber-50 text-amber-700 ring-amber-200',
                        'Pending': 'bg-amber-50 text-amber-700 ring-amber-200',
                        'Rejected': 'bg-red-50 text-red-700 ring-red-200',
                    };

                    return classes[status] || 'bg-slate-100 text-slate-600 ring-slate-200';
                },

                getPaymentStatus(order) {
                    if (!order) {
                        return 'Pending';
                    }

                    const payments = order.payment_history || [];

                    const verifiedAmount = payments
                        .filter(payment => payment.status === 'Verified')
                        .reduce((total, payment) => total + Number(payment.amount || 0), 0);

                    const orderAmount = Number(order.amount || 0);

                    if (orderAmount > 0 && verifiedAmount >= orderAmount) {
                        return 'Paid';
                    }

                    if (verifiedAmount > 0) {
                        return 'Partially Paid';
                    }

                    return order.payment_status || 'Pending';
                },

                getPaidAmount(order) {
                    if (!order) {
                        return 0;
                    }

                    return (order.payment_history || [])
                        .filter(payment => payment.status === 'Verified')
                        .reduce((total, payment) => total + Number(payment.amount || 0), 0);
                },

                getRemainingBalance(order) {
                    if (!order) {
                        return 0;
                    }

                    return Math.max(
                        0,
                        Number(order.amount || 0) - this.getPaidAmount(order)
                    );
                },

                paymentSummaryClass(status) {
                    const classes = {
                        'Paid': 'bg-green-50 text-green-700',
                        'Partially Paid': 'bg-blue-50 text-blue-700',
                        'Pending': 'bg-amber-50 text-amber-700',
                        'Under Review': 'bg-amber-50 text-amber-700',
                        'Rejected': 'bg-red-50 text-red-700',
                    };

                    return classes[status] || 'bg-slate-100 text-slate-600';
                },
            };
        }
    </script>
@endsection
