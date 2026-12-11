            @extends('layouts.app')

            @section('title', __('Purchase History'))

            @section('content')
            @if ($orders->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @endif
            </section>

            {{-- Order detail modal --}}
            <div x-cloak x-show="selectedOrderId !== null" x-transition.opacity
                class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5"
                role="presentation" @click.self="selectedOrderId = null">
                <section x-show="selectedOrder" x-transition
                    class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl"
                    role="dialog" aria-modal="true" aria-labelledby="history-order-detail-title">
                    <template x-if="selectedOrder">
                        <div>
                            <header
                                class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-5 backdrop-blur sm:px-7">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-violet-700"
                                        x-text="selectedOrder.business_name"></p>
                                    <h2 id="history-order-detail-title"
                                        class="mt-1 text-xl font-bold tracking-tight text-slate-900"
                                        x-text="selectedOrder.po_number"></h2>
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
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                            {{ __('Order date') }}</p>
                                        <p class="mt-2 text-sm font-semibold text-slate-900"
                                            x-text="formatDate(selectedOrder.order_date)"></p>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 p-4">
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                            {{ __('Expected delivery') }}</p>
                                        <p class="mt-2 text-sm font-semibold text-slate-900"
                                            x-text="formatDate(selectedOrder.expected_delivery_date)"></p>
                                    </div>
                                    <div class="rounded-xl bg-violet-50 p-4">
                                        <p class="text-xs font-medium uppercase tracking-wide text-violet-700">
                                            {{ __('Order total') }}</p>
                                        <p class="mt-2 text-sm font-bold text-violet-900"
                                            x-text="formatMoney(selectedOrder.total_amount)"></p>
                                    </div>
                                </div>

                                <section>
                                    <div class="mb-3 flex items-center justify-between gap-3">
                                        <h3 class="font-semibold text-slate-900">{{ __('Order items') }}</h3>
                                        <span class="text-xs text-slate-500"
                                            x-text="`${(selectedOrder.items || []).length} {{ __('items') }}`"></span>
                                    </div>
                                    <div class="overflow-hidden rounded-xl border border-slate-200">
                                        <template x-if="(selectedOrder.items || []).length">
                                            <div class="divide-y divide-slate-100">
                                                <template x-for="(item, index) in (selectedOrder.items || [])"
                                                    :key="`${selectedOrder.id}-${index}`">
                                                    <div
                                                        class="grid gap-2 px-4 py-3 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                                        <p class="text-sm font-medium text-slate-800"
                                                            x-text="item.material_name"></p>
                                                        <p class="text-sm text-slate-600"
                                                            x-text="`${Number(item.ordered_quantity || 0).toLocaleString()} ${item.unit_symbol || ''}`">
                                                        </p>
                                                        <p class="text-sm font-semibold text-slate-900 sm:text-right"
                                                            x-text="formatMoney(item.line_total)"></p>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                        <p x-show="!(selectedOrder.items || []).length"
                                            class="px-4 py-5 text-sm text-slate-500">
                                            {{ __('No item details are available for this order.') }}
                                        </p>
                                    </div>
                                </section>

                                <section>
                                    <div class="mb-3">
                                        <h3 class="font-semibold text-slate-900">{{ __('Payment history') }}</h3>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ __('Payment requests and recorded confirmations for this purchase order.') }}
                                        </p>
                                    </div>
                                    <div class="space-y-3">
                                        <template x-for="(payment, index) in (selectedOrder.payment_history || [])"
                                            :key="`${selectedOrder.id}-payment-${index}`">
                                            <article class="rounded-xl border border-slate-200 p-4">
                                                <div class="flex flex-wrap items-start justify-between gap-3">
                                                    <div>
                                                        <p class="text-sm font-semibold text-slate-900"
                                                            x-text="payment.payment_record_id ? (payment.payment_method || payment.request_type || '{{ __('Payment') }}') : (payment.request_type || '{{ __('Payment request') }}')">
                                                        </p>
                                                        <p class="mt-1 text-xs text-slate-500"
                                                            x-text="payment.payment_record_id ? formatDate(payment.paid_at) : `{{ __('Due') }}: ${formatDate(payment.due_date)}`">
                                                        </p>
                                                    </div>
                                                    <span
                                                        class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700"
                                                        x-text="payment.confirmation_status || payment.request_status || '{{ __('Pending') }}'"></span>
                                                </div>
                                                <div class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                                                    <p class="text-slate-600">
                                                        {{ __('Requested') }}:
                                                        <span class="font-medium text-slate-900"
                                                            x-text="formatMoney(payment.requested_amount)"></span>
                                                    </p>
                                                    <p x-show="payment.payment_record_id" class="text-slate-600">
                                                        {{ __('Paid') }}:
                                                        <span class="font-medium text-slate-900"
                                                            x-text="formatMoney(payment.paid_amount)"></span>
                                                    </p>
                                                    <p x-show="payment.payment_reference" class="text-slate-600">
                                                        {{ __('Reference') }}:
                                                        <span class="font-medium text-slate-900"
                                                            x-text="payment.payment_reference"></span>
                                                    </p>
                                                    <p x-show="payment.confirmed_at" class="text-slate-600">
                                                        {{ __('Confirmed') }}:
                                                        <span class="font-medium text-slate-900"
                                                            x-text="formatDate(payment.confirmed_at)"></span>
                                                    </p>
                                                </div>
                                                <p x-show="payment.payment_notes || payment.request_description"
                                                    class="mt-3 text-sm leading-6 text-slate-600"
                                                    x-text="payment.payment_notes || payment.request_description"></p>
                                            </article>
                                        </template>
                                        <p x-show="!(selectedOrder.payment_history || []).length"
                                            class="rounded-xl border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500">
                                            {{ __('No payment requests or confirmations have been recorded for this order.') }}
                                        </p>
                                    </div>
                                </section>

                                <section x-show="selectedOrder.notes">
                                    <h3 class="font-semibold text-slate-900">{{ __('Order notes') }}</h3>
                                    <p class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600"
                                        x-text="selectedOrder.notes"></p>
                                </section>
                            </div>
                        </div>
                    </template>
                </section>
            </div>
        @endsection
