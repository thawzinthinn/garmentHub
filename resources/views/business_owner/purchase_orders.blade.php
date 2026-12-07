@extends('layouts.app')

@section('title', __('Purchase Orders'))

@section('content')
    @php
        $statusClasses = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'confirmed' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'processing' => 'bg-violet-50 text-violet-700 ring-violet-200',
            'shipped' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'refunded' => 'bg-slate-100 text-slate-700 ring-slate-200',
        ];
        $purchaseOrdersUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'purchase-orders',
        ]);
        $rfqsUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'rfqs',
        ]);
    @endphp

    <div
        x-data="{
            orders: @js($orders->items()),
            selectedOrderId: null,
            get selectedOrder() {
                return this.orders.find(order => Number(order.id) === Number(this.selectedOrderId)) || null;
            },
            formatMoney(amount) {
                return 'MMK ' + Number(amount || 0).toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            },
            formatDate(value) {
                if (!value) return '—';
                const date = new Date(value + 'T00:00:00');
                return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }
        }"
        @keydown.escape.window="selectedOrderId = null"
        class="space-y-6"
    >
        <header class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold text-violet-700">{{ __('Procurement & Suppliers') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Purchase Orders') }}
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    {{ __('Track supplier orders, delivery dates, order value, and payment confirmations for your businesses.') }}
                </p>
            </div>
            <a href="{{ $rfqsUrl }}"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('Review supplier quotes') }}
            </a>
        </header>

        @if ($ownedBusinessCount === 0)
            <div role="status" class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                <x-icon name="layers" class="mt-0.5 h-5 w-5 shrink-0" />
                <div>
                    <p class="font-semibold">{{ __('No business is linked to this account') }}</p>
                    <p class="mt-1 text-sm leading-6 text-amber-800">
                        {{ __('Purchase orders will appear here after a business is associated with your login.') }}
                    </p>
                </div>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Purchase order summary') }}">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Total orders') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($summary['total']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Across your linked businesses') }}</p>
            </article>
            <article class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Awaiting confirmation') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-amber-700">{{ number_format($summary['pending']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Pending supplier action') }}</p>
            </article>
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('In progress') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-violet-700">{{ number_format($summary['in_progress']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Confirmed, processing, or shipped') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Total order value') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                    {{ number_format($summary['total_value'], 0) }} <span class="text-sm font-semibold text-slate-500">MMK</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Value of your purchase orders') }}</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="purchase-orders-heading">
            <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 id="purchase-orders-heading" class="text-base font-semibold text-slate-900">{{ __('Order register') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('Only orders belonging to businesses registered to your login are shown.') }}
                    </p>
                </div>

                <form method="GET" action="{{ $purchaseOrdersUrl }}" class="grid gap-2 sm:grid-cols-[minmax(12rem,1fr)_auto_auto]">
                    <label class="sr-only" for="order-search">{{ __('Search orders') }}</label>
                    <input id="order-search" name="search" type="search" value="{{ $search }}"
                        placeholder="{{ __('Search order, supplier, or business') }}"
                        class="input-control min-w-0">
                    <label class="sr-only" for="order-status">{{ __('Filter by status') }}</label>
                    <select id="order-status" name="status" class="input-control sm:min-w-40">
                        <option value="all" @selected($statusFilter === 'all')>{{ __('All statuses') }}</option>
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->key }}" @selected($statusFilter === $status->key)>
                                {{ $status->value }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary">{{ __('Filter') }}</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th scope="col" class="px-5 py-3.5 sm:px-6">{{ __('Purchase order') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Supplier') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Order date') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Expected delivery') }}</th>
                            <th scope="col" class="px-5 py-3.5 text-right">{{ __('Total') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Status') }}</th>
                            <th scope="col" class="px-5 py-3.5 text-right">{{ __('Details') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            <tr class="transition hover:bg-violet-50/40">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="text-sm font-semibold text-slate-900">{{ $order->po_number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $order->business_name }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-slate-800">{{ $order->supplier_name }}</p>
                                    @if ($order->supplier_email)
                                        <p class="mt-1 text-xs text-slate-500">{{ $order->supplier_email }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $order->expected_delivery_date
                                        ? \Illuminate\Support\Carbon::parse($order->expected_delivery_date)->format('d M Y')
                                        : '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-slate-900">
                                    {{ number_format((float) $order->total_amount, 0) }} MMK
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$order->status_key] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $order->status_label ?? __('Unknown') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <button type="button" @click="selectedOrderId = {{ (int) $order->id }}"
                                        class="rounded-lg px-3 py-2 text-sm font-semibold text-violet-700 transition hover:bg-violet-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500">
                                        {{ __('View') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-14 text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                        <x-icon name="layout-dashboard" class="h-6 w-6" />
                                    </span>
                                    <p class="mt-4 font-semibold text-slate-900">
                                        {{ $search || $statusFilter !== 'all'
                                            ? __('No matching purchase orders')
                                            : __('No purchase orders yet') }}
                                    </p>
                                    <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-slate-500">
                                        {{ $search || $statusFilter !== 'all'
                                            ? __('Try a different search or clear the selected filters.')
                                            : __('Orders created from your accepted supplier quotations will appear here.') }}
                                    </p>
                                    @if ($search || $statusFilter !== 'all')
                                        <a href="{{ $purchaseOrdersUrl }}" class="mt-4 inline-flex text-sm font-semibold text-violet-700 hover:text-violet-900">
                                            {{ __('Clear filters') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $orders->links() }}
                </div>
            @endif
        </section>

        <div x-cloak x-show="selectedOrderId !== null" x-transition.opacity
            class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5"
            role="presentation" @click.self="selectedOrderId = null">
            <section x-show="selectedOrder" x-transition
                class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl"
                role="dialog" aria-modal="true" aria-labelledby="purchase-order-detail-title">
                <template x-if="selectedOrder">
                    <div>
                        <header class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-5 backdrop-blur sm:px-7">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-violet-700" x-text="selectedOrder.business_name"></p>
                                <h2 id="purchase-order-detail-title" class="mt-1 text-xl font-bold tracking-tight text-slate-900" x-text="selectedOrder.po_number"></h2>
                                <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder.supplier_name"></p>
                            </div>
                            <button type="button" @click="selectedOrderId = null"
                                class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500"
                                aria-label="{{ __('Close order details') }}">
                                <x-icon name="x" class="h-5 w-5" />
                            </button>
                        </header>

                        <div class="space-y-7 px-5 py-6 sm:px-7">
                            <div class="grid gap-4 sm:grid-cols-3">
                                <div class="rounded-xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('Order date') }}</p>
                                    <p class="mt-2 text-sm font-semibold text-slate-900" x-text="formatDate(selectedOrder.order_date)"></p>
                                </div>
                                <div class="rounded-xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('Expected delivery') }}</p>
                                    <p class="mt-2 text-sm font-semibold text-slate-900" x-text="formatDate(selectedOrder.expected_delivery_date)"></p>
                                </div>
                                <div class="rounded-xl bg-violet-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-violet-700">{{ __('Order total') }}</p>
                                    <p class="mt-2 text-sm font-bold text-violet-900" x-text="formatMoney(selectedOrder.total_amount)"></p>
                                </div>
                            </div>

                            <section>
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <h3 class="font-semibold text-slate-900">{{ __('Order items') }}</h3>
                                    <span class="text-xs text-slate-500" x-text="`${selectedOrder.items.length} {{ __('items') }}`"></span>
                                </div>
                                <div class="overflow-hidden rounded-xl border border-slate-200">
                                    <template x-if="selectedOrder.items.length">
                                        <div class="divide-y divide-slate-100">
                                            <template x-for="(item, index) in selectedOrder.items" :key="`${selectedOrder.id}-${index}`">
                                                <div class="grid gap-2 px-4 py-3 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                                    <p class="text-sm font-medium text-slate-800" x-text="item.material_name"></p>
                                                    <p class="text-sm text-slate-600" x-text="`${Number(item.ordered_quantity).toLocaleString()} ${item.unit_symbol}`"></p>
                                                    <p class="text-sm font-semibold text-slate-900 sm:text-right" x-text="formatMoney(item.line_total)"></p>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    <p x-show="!selectedOrder.items.length" class="px-4 py-5 text-sm text-slate-500">
                                        {{ __('No item details are available for this order.') }}
                                    </p>
                                </div>
                            </section>

                            <section>
                                <div class="mb-3">
                                    <h3 class="font-semibold text-slate-900">{{ __('Payment confirmation history') }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('Payment requests and recorded confirmations for this purchase order.') }}</p>
                                </div>
                                <div class="space-y-3">
                                    <template x-for="(payment, index) in selectedOrder.payment_history" :key="`${selectedOrder.id}-payment-${index}`">
                                        <article class="rounded-xl border border-slate-200 p-4">
                                            <div class="flex flex-wrap items-start justify-between gap-3">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-900"
                                                        x-text="payment.payment_record_id ? (payment.payment_method || payment.request_type || '{{ __('Payment') }}') : (payment.request_type || '{{ __('Payment request') }}')"></p>
                                                    <p class="mt-1 text-xs text-slate-500"
                                                        x-text="payment.payment_record_id ? formatDate(payment.paid_at) : `{{ __('Due') }}: ${formatDate(payment.due_date)}`"></p>
                                                </div>
                                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700"
                                                    x-text="payment.confirmation_status || payment.request_status || '{{ __('Pending') }}'"></span>
                                            </div>
                                            <div class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                                                <p class="text-slate-600">
                                                    {{ __('Requested') }}:
                                                    <span class="font-medium text-slate-900" x-text="formatMoney(payment.requested_amount)"></span>
                                                </p>
                                                <p x-show="payment.payment_record_id" class="text-slate-600">
                                                    {{ __('Paid') }}:
                                                    <span class="font-medium text-slate-900" x-text="formatMoney(payment.paid_amount)"></span>
                                                </p>
                                                <p x-show="payment.payment_reference" class="text-slate-600">
                                                    {{ __('Reference') }}:
                                                    <span class="font-medium text-slate-900" x-text="payment.payment_reference"></span>
                                                </p>
                                                <p x-show="payment.confirmed_at" class="text-slate-600">
                                                    {{ __('Confirmed') }}:
                                                    <span class="font-medium text-slate-900" x-text="formatDate(payment.confirmed_at)"></span>
                                                </p>
                                            </div>
                                            <p x-show="payment.payment_notes || payment.request_description" class="mt-3 text-sm leading-6 text-slate-600"
                                                x-text="payment.payment_notes || payment.request_description"></p>
                                        </article>
                                    </template>
                                    <p x-show="!selectedOrder.payment_history.length" class="rounded-xl border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500">
                                        {{ __('No payment requests or confirmations have been recorded for this order.') }}
                                    </p>
                                </div>
                            </section>

                            <section x-show="selectedOrder.notes">
                                <h3 class="font-semibold text-slate-900">{{ __('Order notes') }}</h3>
                                <p class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600" x-text="selectedOrder.notes"></p>
                            </section>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </div>
@endsection
