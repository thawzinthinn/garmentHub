@extends('layouts.app')

@section('title', __('My RFQs'))

@section('content')
    @php
        $sentRfqs = isset($ownerRfqs) ? $ownerRfqs : collect();
    @endphp

    <div x-data="rfqsPage(@js($sentRfqs))" class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6">
        {{-- Page Header --}}
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold text-violet-700">{{ __('Procurement & Suppliers') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ __('My RFQs') }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Create material requests and send them to suppliers for quotation.') }}
                </p>
            </div>

            <a href="{{ route('supplier.marketplace.index', ['roleSlug' => $roleSlug]) }}"
                class="inline-flex items-center justify-center rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700">
                {{ __('Create New RFQ') }}
            </a>
        </header>

        {{-- Summary Cards --}}
        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('Sent RFQs') }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900" x-text="rfqs.length"></p>
                <p class="mt-2 text-xs text-violet-600">{{ __('Requests submitted to suppliers') }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('Awaiting Responses') }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900" x-text="awaitingCount"></p>
                <p class="mt-2 text-xs text-amber-600">{{ __('Suppliers have not responded yet') }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('Quotations Received') }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900" x-text="receivedCount"></p>
                <p class="mt-2 text-xs text-green-600">{{ __('Ready to review') }}</p>
            </div>
        </section>

        @if (!empty($goodsReceiptHistory))
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">Goods Receiving History</h2>
                    <p class="mt-1 text-sm text-slate-500">Employee inspection records for supplier deliveries.</p>
                </header>
                <div class="divide-y divide-slate-100">
                    @foreach ($goodsReceiptHistory as $receipt)
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-violet-700">{{ $receipt['rfq_number'] }}</p>
                                    <p class="mt-1 text-sm text-slate-600">Supplier: {{ $receipt['supplier'] }} · Recorded by {{ $receipt['receiver'] ?: 'Employee' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($receipt['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ in_array($receipt['decision'], ['accepted'], true) ? 'bg-emerald-50 text-emerald-700' : ($receipt['decision'] === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ \Illuminate\Support\Str::headline($receipt['decision']) }}
                                </span>
                            </div>
                            <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
                                <table class="min-w-full text-left text-sm">
                                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                        <tr>
                                            <th class="px-4 py-2.5">Material / color</th>
                                            <th class="px-4 py-2.5">Order quantity</th>
                                            <th class="px-4 py-2.5">Received</th>
                                            <th class="px-4 py-2.5">Rejected</th>
                                            <th class="px-4 py-2.5">Stock added</th>
                                            <th class="px-4 py-2.5">New stock balance</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($receipt['items'] as $item)
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-slate-800">
                                                    {{ $item['name'] }}
                                                    @if ($item['colors'])
                                                        <div class="mt-1 flex flex-wrap gap-1">
                                                            @foreach ($item['colors'] as $color)
                                                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-normal text-slate-600">
                                                                    <span class="h-2.5 w-2.5 rounded-full border border-slate-300" style="background-color: {{ $color['code'] ?: '#e2e8f0' }}"></span>
                                                                    {{ $color['name'] }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-slate-600">{{ number_format($item['order_quantity'], 3) }} {{ $item['unit'] }}</td>
                                                <td class="px-4 py-3 text-slate-600">{{ number_format($item['received_quantity'], 3) }} {{ $item['unit'] }}</td>
                                                <td class="px-4 py-3 font-medium text-rose-700">{{ number_format($item['rejected_quantity'], 3) }} {{ $item['unit'] }}</td>
                                                <td class="px-4 py-3 font-medium text-emerald-700">{{ number_format($item['accepted_quantity'], 3) }} {{ $item['unit'] }}</td>
                                                <td class="px-4 py-3 text-slate-700">{{ $item['new_stock'] === null ? '—' : number_format($item['new_stock'], 3) . ' ' . $item['unit'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if ($receipt['notes'])
                                <p class="mt-3 text-sm text-slate-600"><span class="font-medium">Employee note:</span> {{ $receipt['notes'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- RFQ Process --}}
        <div class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('RFQ Process') }}</h2>

            <div class="mt-4 grid gap-4 sm:grid-cols-4">
                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">1</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ __('Create RFQ') }}</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Enter material requirements.') }}</p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">2</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ __('Send to Supplier') }}</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            {{ __('Submit the request to one supplier.') }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">3</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ __('Review Quotations') }}</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Compare supplier prices and terms.') }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-700">4</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ __('Create Purchase Order') }}</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Proceed after accepting a quote.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 lg:flex-row">
                <input type="search" x-model.debounce.250ms="search"
                    placeholder="{{ __('Search RFQ, supplier or material...') }}"
                    class="w-full flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">

                <select x-model="statusFilter"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                    <option value="All Statuses">{{ __('All Statuses') }}</option>
                    <option value="Awaiting Quotations">{{ __('Awaiting Quotations') }}</option>
                    <option value="Quotation Received">{{ __('Quotation Received') }}</option>
                    <option value="Partially Paid">{{ __('Partially Paid') }}</option>
                    <option value="Payment Under Review">{{ __('Payment Under Review') }}</option>
                    <option value="Paid">{{ __('Paid') }}</option>
                    <option value="Closed">{{ __('Closed') }}</option>
                </select>

                <button type="button" @click="resetFilters()"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    {{ __('Reset') }}
                </button>
            </div>
        </div>


        {{-- Submitted RFQs --}}

        {{-- Submitted RFQs --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Compact Section Header --}}
            <div
                class="flex flex-col justify-between gap-2 border-b border-slate-100 px-4 py-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">{{ __('Submitted RFQs') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ __('Manage your material requests and supplier responses.') }}
                    </p>
                </div>

                <span
                    class="inline-flex w-fit items-center rounded-lg bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                    <span x-text="materialRequestCount"></span>
                    <span class="ml-1">{{ __('Requests') }}</span>
                </span>
            </div>

            {{-- Compact Table --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1180px] table-fixed text-left text-xs xl:min-w-0">

                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="w-[15%] px-2 py-3">{{ __('RFQ / Material') }}</th>
                            <th class="w-[8%] px-2 py-3">{{ __('Supplier') }}</th>
                            <th class="w-[8%] px-2 py-3">{{ __('Quantity') }}</th>
                            <th class="w-[15%] px-2 py-3">{{ __('Estimated Total (MMK)') }}</th>
                            <th class="w-[8%] px-2 py-3">{{ __('Deadline') }}</th>
                            <th class="w-[9%] px-2 py-3">{{ __('Delivery Address') }}</th>
                            <th class="w-[12%] px-2 py-3">{{ __('Payment') }}</th>
                            <th class="w-[10%] px-2 py-3">{{ __('Status') }}</th>
                            <th class="w-[15%] px-2 py-3 text-right">{{ __('Action') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <template x-for="rfq in filteredRfqs" :key="rfq._rowKey">
                            <tr class="transition hover:bg-violet-50/40">

                                {{-- RFQ / Material --}}
                                <td class="px-2 py-3">
                                    <p class="font-bold text-violet-700" x-text="rfq.ref"></p>
                                    <div class="mt-1">
                                        <p class="max-w-[180px] truncate font-medium text-slate-800" :title="rfq.lineItem.name" x-text="rfq.lineItem.name"></p>
                                        <p class="mt-0.5 text-[10px] text-slate-400" x-text="rfq.lineItem.category || 'Materials'"></p>
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            <template x-for="color in (rfq.lineItem.colors || [])" :key="color.id">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] text-slate-600">
                                                    <span class="h-2.5 w-2.5 rounded-full border border-slate-300" :style="'background-color: ' + color.code"></span>
                                                    <span x-text="color.name"></span>
                                                </span>
                                            </template>
                                        </div>
                                    </div>
                                </td>

                                {{-- Supplier --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="px-2 py-3">
                                    <p class="max-w-[145px] truncate font-medium text-slate-700" :title="rfq.supplier"
                                        x-text="rfq.supplier"></p>
                                </td>

                                {{-- Quantity --}}
                                <td class="px-2 py-3">
                                    <span class="inline-flex whitespace-nowrap rounded-md bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-700" x-text="formatQuantity(rfq.lineItem.quantity, rfq.lineItem.unit)"></span>
                                </td>

                                {{-- Estimated total based on supplier listing prices at request time --}}
                                <td class="whitespace-nowrap px-2 py-3 font-semibold text-slate-700"
                                    >
                                    <p x-text="formatMoney(rfq.lineItem.amount)"></p>
                                    <p x-show="rfq._itemIndex === 0 && rfq.quotation_total_amount > 0" class="mt-1 text-[10px] font-medium text-violet-700" x-text="'RFQ balance: ' + formatMoney(rfq.remaining_amount)"></p>
                                </td>

                                {{-- Deadline --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="px-2 py-3">
                                    <span class="whitespace-nowrap font-medium text-slate-600"
                                        x-text="formatDate(rfq.deadline)"></span>
                                </td>

                                {{-- Delivery Address --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="px-2 py-3">
                                    <div class="flex max-w-[180px] items-start gap-1.5">
                                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-violet-500" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z" />
                                            <circle cx="12" cy="9" r="2.5" stroke-width="1.8" />
                                        </svg>

                                        <p class="line-clamp-2 text-[11px] leading-4 text-slate-600"
                                            :title="rfq.delivery_address" x-text="rfq.delivery_address || '—'"></p>
                                    </div>
                                </td>

                                {{-- Payment Preference --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="px-2 py-3">
                                    <span
                                        class="inline-flex max-w-[145px] rounded-md bg-violet-50 px-2 py-1 text-[10px] font-semibold leading-4 text-violet-700"
                                        x-text="rfq.payment_preference || '—'"></span>
                                </td>

                                {{-- Status --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="px-2 py-3">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-1.5 py-1 text-[9px] font-semibold ring-1 ring-inset"
                                        :class="statusClass(rfq.status)" x-text="rfq.status"></span>
                                </td>

                                {{-- Action --}}
                                <td x-show="rfq._itemIndex === 0" :rowspan="rfq._itemCount" class="whitespace-nowrap px-2 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" x-show="canMakePayment(rfq)"
                                            @click="openDetails(rfq)"
                                            class="inline-flex h-8 items-center rounded-lg bg-green-600 px-2 text-[11px] font-semibold text-white shadow-sm transition hover:bg-green-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-offset-2">
                                            {{ __('Make Payment') }}
                                        </button>
                                        <button type="button" @click="openDetails(rfq)"
                                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                                <circle cx="12" cy="12" r="2.5" stroke-width="1.8" />
                                            </svg>
                                            {{ __('View') }}
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        </template>

                        {{-- Empty State --}}
                        <tr x-show="filteredRfqs.length === 0">
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div
                                    class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <p class="mt-3 text-sm font-semibold text-slate-800">
                                    {{ __('No RFQs found') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ __('Try changing your search or status filter.') }}
                                </p>

                                <a href="{{ route('supplier.marketplace.index', ['roleSlug' => $roleSlug]) }}"
                                    class="mt-3 inline-flex rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-violet-700">
                                    {{ __('Create an RFQ') }}
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 bg-slate-50 px-4 py-2 xl:hidden">
                <p class="text-[10px] text-slate-400">
                    {{ __('Scroll horizontally to view all RFQ information on smaller screens.') }}
                </p>
            </div>
        </div>




        {{-- Centered RFQ Details Modal --}}
        <template x-if="selectedRfq">
            <div x-show="detailsOpen" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6"
                @keydown.escape.window="detailsOpen = false">

                <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="detailsOpen = false"></div>

                <section x-show="detailsOpen" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="translate-y-4 scale-95 opacity-0"
                    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                    x-transition:leave-end="translate-y-4 scale-95 opacity-0"
                    class="relative z-10 my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

                    {{-- Modal Header --}}
                    <div
                        class="flex items-start justify-between border-b border-slate-100 bg-gradient-to-r from-violet-50 to-white px-6 py-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-lg bg-violet-100 px-3 py-1 text-xs font-bold text-violet-700"
                                    x-text="selectedRfq.ref"></span>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                    :class="statusClass(selectedRfq.status)" x-text="selectedRfq.status"></span>
                            </div>

                            <h2 class="mt-3 text-xl font-bold tracking-tight text-slate-900">
                                {{ __('RFQ Details') }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ __('Review your material request and delivery requirements.') }}
                            </p>
                        </div>

                        <button type="button" @click="detailsOpen = false"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                            aria-label="{{ __('Close') }}">
                            ×
                        </button>
                    </div>

                    {{-- Modal Content --}}
                    <div class="max-h-[65vh] space-y-5 overflow-y-auto p-6">

                        {{-- Supplier and Material --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ __('Request Information') }}
                            </h3>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                        </svg>
                                        {{ __('Supplier') }}
                                    </div>
                                    <p class="mt-2 font-semibold text-slate-900" x-text="selectedRfq.supplier || '—'">
                                    </p>
                                </div>

                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M4 7h16M4 12h16M4 17h16" />
                                        </svg>
                                        {{ __('Material / Item') }}
                                    </div>
                                    <div class="mt-2 space-y-3">
                                        <template x-for="(item, itemIndex) in (selectedRfq.items?.length ? selectedRfq.items : [{ name: selectedRfq.item, category: selectedRfq.category, colors: selectedRfq.colors || [] }])" :key="item.id || itemIndex">
                                            <div :class="itemIndex ? 'border-t border-slate-200 pt-3' : ''">
                                                <p class="font-semibold text-slate-900" x-text="item.name || '—'"></p>
                                                <p class="mt-1 text-xs text-slate-500" x-text="item.category || 'Materials'"></p>
                                                <p class="mt-1 text-xs font-medium text-violet-700" x-text="formatQuantity(item.quantity, item.unit)"></p>
                                                <p class="mt-1 text-xs font-semibold text-slate-700" x-text="formatMoney(item.amount)"></p>
                                                <div class="mt-2 flex flex-wrap gap-1.5">
                                                    <template x-for="color in (item.colors || [])" :key="color.id">
                                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-600">
                                                            <span class="h-3 w-3 rounded-full border border-slate-300" :style="'background-color: ' + color.code"></span>
                                                            <span x-text="color.name"></span>
                                                        </span>
                                                    </template>
                                                    <span x-show="!item.colors?.length" class="text-xs text-slate-400">No colors listed</span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 sm:col-span-2">
                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M4 7h16M4 12h16M4 17h16" />
                                        </svg>
                                        {{ __('Requested Quantity') }}
                                    </div>
                                    <div class="mt-2 space-y-2">
                                        <template x-for="(item, itemIndex) in (selectedRfq.items?.length ? selectedRfq.items : [{ quantity: selectedRfq.quantity, unit: selectedRfq.unit }])" :key="item.id || itemIndex">
                                            <p class="text-sm font-bold text-violet-700" x-text="formatQuantity(item.quantity, item.unit)"></p>
                                        </template>
                                    </div>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-violet-50 p-4 sm:col-span-2">
                                    <div class="flex items-center gap-2 text-xs font-medium text-violet-700">
                                        {{ __('Estimated Total Amount') }}
                                    </div>
                                    <p class="mt-2 text-lg font-bold text-violet-800"
                                        x-text="formatMoney(selectedRfq.total_amount)"></p>
                                </div>
                            </div>
                        </div>

                        {{-- Schedule --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ __('Request Schedule') }}
                            </h3>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <p class="text-xs font-medium text-slate-500">{{ __('Quotation Deadline') }}</p>
                                    <p class="mt-2 font-semibold text-slate-900"
                                        x-text="formatDate(selectedRfq.deadline)"></p>
                                </div>

                                <div class="rounded-xl border border-slate-200 p-4">
                                    <p class="text-xs font-medium text-slate-500">{{ __('Requested Delivery Date') }}
                                    </p>
                                    <p class="mt-2 font-semibold text-slate-900"
                                        x-text="formatDate(selectedRfq.delivery_date)"></p>
                                </div>
                            </div>
                        </div>

                        {{-- Delivery --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ __('Delivery Information') }}
                            </h3>

                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 20a2 2 0 100-4 2 2 0 000 4zM17 20a2 2 0 100-4 2 2 0 000 4z" />
                                    </svg>
                                    {{ __('Delivery Address') }}
                                </div>
                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-800"
                                    x-text="selectedRfq.delivery_address || '—'"></p>
                            </div>
                        </div>

                        {{-- Commercial Terms --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ __('Commercial Terms') }}
                            </h3>

                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-xs font-medium text-slate-500">{{ __('Payment Preference') }}</p>
                                <p class="mt-2 font-semibold text-slate-900"
                                    x-text="selectedRfq.payment_preference || '—'"></p>
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ __('Additional Notes') }}
                            </h3>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="whitespace-pre-line text-sm leading-6 text-slate-700"
                                    x-text="selectedRfq.notes || 'No additional notes provided.'"></p>
                            </div>
                        </div>

                        <section x-show="selectedRfq.quotations?.length" class="space-y-3">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    {{ __('Supplier Payment Accounts') }}</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ __('Use these details to pay the supplier for the accepted quotation.') }}</p>
                            </div>
                            <template x-for="quote in (selectedRfq.quotations || [])" :key="quote.id">
                                <article class="space-y-3 rounded-xl border border-violet-200 bg-violet-50/50 p-4">
                                    <div class="flex flex-wrap justify-between gap-2">
                                        <p class="font-semibold text-slate-900" x-text="quote.supplier"></p>
                                        <p class="text-xs text-slate-500" x-text="quote.number"></p>
                                    </div>
                                    <p class="text-sm font-bold text-violet-800"
                                        x-text="formatMoney(quote.total_amount)"></p>
                                    <div>
                                        <p class="text-xs font-medium text-slate-500">Supplier available colors</p>
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            <template x-for="color in (quote.colors || [])" :key="color.id">
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-violet-100 bg-white px-2 py-1 text-[11px] text-slate-700">
                                                    <span class="h-3 w-3 rounded-full border border-slate-300" :style="'background-color: ' + color.code"></span>
                                                    <span x-text="color.name"></span>
                                                </span>
                                            </template>
                                            <span x-show="!quote.colors?.length" class="text-xs text-slate-400">No colors listed</span>
                                        </div>
                                    </div>
                                    <div class="grid gap-2 rounded-lg bg-white p-3 text-sm sm:grid-cols-3">
                                        <p><span class="text-slate-500">Paid:</span> <strong x-text="formatMoney(quote.paid_amount)"></strong></p>
                                        <p><span class="text-slate-500">Remaining:</span> <strong class="text-violet-700" x-text="formatMoney(quote.remaining_amount)"></strong></p>
                                        <p><span class="text-slate-500">Status:</span> <strong x-text="quote.payment_status"></strong></p>
                                    </div>
                                    <p x-show="quote.pending_amount > 0" class="text-xs text-amber-700"
                                        x-text="formatMoney(quote.pending_amount) + ' pending supplier verification'"></p>
                                    <p class="text-sm font-medium text-violet-800"
                                        x-text="(quote.methods || []).join(', ') || 'No payment methods saved'"></p>
                                    <template x-for="payment in (quote.payment_options || [])" :key="payment.id">
                                        <div class="grid gap-3 rounded-lg bg-white p-3 text-sm sm:grid-cols-[1fr_auto]">
                                            <div>
                                                <p class="font-semibold text-slate-900" x-text="payment.payment_name"></p>
                                                <p class="mt-1"><strong>Account holder:</strong> <span x-text="payment.account_holder_name"></span></p>
                                                <p><strong>Account number:</strong> <span x-text="payment.account_number"></span></p>
                                            </div>
                                            <img x-show="payment.image_url" :src="payment.image_url" :alt="payment.payment_name + ' payment QR'"
                                                class="h-28 w-28 rounded border border-slate-200 bg-white object-contain p-1">
                                        </div>
                                    </template>
                                </article>
                            </template>
                            <p x-show="!selectedRfq.quotations?.length"
                                class="rounded-lg bg-amber-50 p-3 text-sm text-amber-800">
                                {{ __('No supplier quotation or payment profile is available yet.') }}</p>
                        </section>
                    </div>


                    {{-- Modal Footer --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-between">

                        {{-- Delete RFQ Button --}}
                        <button type="button" x-show="canDeleteRfq(selectedRfq)" x-cloak
                            @click="deleteRfq(selectedRfq)"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5m4-5v5" />
                            </svg>

                            {{ __('Delete RFQ') }}
                        </button>

                        {{-- Close Button --}}
                        <div class="flex justify-end gap-2">
                            <button type="button" x-show="canMakePayment(selectedRfq)"
                                @click="openPaymentModal()"
                                class="rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                                {{ __('Make Payment') }}
                            </button>
                            <button type="button" @click="detailsOpen = false"
                                class="rounded-xl bg-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">

                                {{ __('Close') }}
                            </button>
                        </div>

                    </div>
                </section>
            </div>
        </template>

        {{-- Separate Payment Modal (third dialog) --}}
        <div x-show="paymentModalOpen" x-cloak
            class="fixed inset-0 z-[70] flex items-center justify-center overflow-y-auto p-4 sm:p-6"
            @keydown.escape.window="closePaymentModal()">

            <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm" @click="closePaymentModal()"></div>

            <section x-show="paymentModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-4 scale-95 opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                x-transition:leave-end="translate-y-4 scale-95 opacity-0"
                class="relative z-10 my-auto max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                {{-- Payment Modal Header --}}
                <div
                    class="flex items-start justify-between border-b border-slate-100 bg-gradient-to-r from-green-50 to-white px-6 py-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-green-100 px-3 py-1 text-xs font-bold text-green-700"
                                x-text="selectedRfq?.ref || ''"></span>
                            <span
                                class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">
                                {{ __('Payment') }}
                            </span>
                        </div>
                        <h2 class="mt-3 text-xl font-bold tracking-tight text-slate-900">
                            {{ __('Make Payment') }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Enter the transaction details for this supplier payment.') }}
                        </p>
                    </div>

                    <button type="button" @click="closePaymentModal()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="{{ __('Close') }}">
                        ×
                    </button>
                </div>

                {{-- Selected RFQ Summary --}}
                <div class="border-b border-slate-100 bg-slate-50 px-6 py-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Supplier') }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedRfq?.supplier || '—'">
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Material / Item') }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedRfq?.item || '—'"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Quotation Total') }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900" x-text="formatMoney(selectedPaymentQuotation?.total_amount)"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Remaining Balance') }}</p>
                            <p class="mt-1 text-sm font-bold text-violet-700" x-text="formatMoney(selectedPaymentQuotation?.remaining_amount)"></p>
                        </div>
                    </div>
                </div>

                {{-- Payment Form --}}
                <form class="space-y-5 p-6" @submit.prevent="submitPayment()">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Amount paid') }} <span class="text-red-500">*</span>
                            <input type="number" min="0.01" step="0.01" required
                                :max="availablePaymentAmount(selectedPaymentQuotation)"
                                x-model="paymentRecord.amount"
                                placeholder="0.00"
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                            <span class="mt-1 block text-xs font-normal text-slate-500">
                                Remaining balance: <span class="font-semibold text-slate-700" x-text="formatMoney(selectedPaymentQuotation?.remaining_amount)"></span>
                            </span>
                            <span x-show="selectedPaymentQuotation?.pending_amount > 0"
                                class="block text-xs font-normal text-amber-700">
                                Pending supplier verification: <span x-text="formatMoney(selectedPaymentQuotation?.pending_amount)"></span>
                            </span>
                        </label>

                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Payment method') }} <span class="text-red-500">*</span>
                            <select required x-model="paymentRecord.method"
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                                <option value="">{{ __('Select method') }}</option>
                                <template x-for="method in (selectedPaymentQuotation?.methods || [])"
                                    :key="method">
                                    <option :value="method" x-text="method"></option>
                                </template>
                            </select>
                            <template x-for="payment in (selectedPaymentQuotation?.payment_options || []).filter(option => option.payment_name === paymentRecord.method)" :key="payment.id">
                                <div class="mt-3 rounded-xl border border-green-100 bg-green-50/60 p-3 font-normal">
                                    <p class="font-semibold text-slate-900" x-text="payment.payment_name"></p>
                                    <p class="mt-1 text-xs text-slate-600" x-text="'Account holder: ' + payment.account_holder_name"></p>
                                    <p class="text-xs text-slate-600" x-text="'Account number: ' + payment.account_number"></p>
                                    <img x-show="payment.image_url" :src="payment.image_url" :alt="payment.payment_name + ' payment QR'" class="mt-3 h-36 w-36 rounded-lg border border-slate-200 bg-white object-contain p-2">
                                </div>
                            </template>
                        </label>

                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Transaction reference') }}
                            <input type="text" x-model="paymentRecord.reference" maxlength="150"
                                placeholder="{{ __('Enter transaction ID or reference') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        </label>

                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Payment date') }} <span class="text-red-500">*</span>
                            <input type="date" required x-model="paymentRecord.date"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        </label>
                    </div>

                    <label
                        class="block cursor-pointer rounded-xl border-2 border-dashed border-green-200 bg-green-50/50 p-6 text-center transition hover:border-green-400 hover:bg-green-50">
                        <span
                            class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-white text-green-600 shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                            </svg>
                        </span>
                        <span class="mt-3 block text-sm font-semibold text-slate-800">
                            {{ __('Upload transaction screenshot') }}
                        </span>
                        <span class="mt-1 block text-xs text-slate-500">
                            {{ __('PNG or JPG, maximum 5 MB') }}
                        </span>
                        <input type="file" accept="image/png,image/jpeg" class="mt-3 block w-full text-sm"
                            @change="setPaymentScreenshot($event)">
                        <img x-show="paymentRecord.preview" :src="paymentRecord.preview"
                            alt="Transaction screenshot preview"
                            class="mx-auto mt-4 max-h-48 rounded-lg border border-slate-200 bg-white object-contain p-1">
                        <span x-show="paymentRecord.fileName" class="mt-2 block text-xs font-medium text-slate-600"
                            x-text="paymentRecord.fileName"></span>
                    </label>


                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="closePaymentModal()"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            {{ __('Submit Payment') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>

        {{-- Create RFQ Modal --}}
        <div x-show="composerOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6"
            @keydown.escape.window="composerOpen = false" @click.self="composerOpen = false">

            <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"></div>

            <section x-show="composerOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-4 scale-95 opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                class="relative z-10 my-auto max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">
                            {{ __('New request') }}
                        </p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">{{ __('Create RFQ') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ __('Provide the material and delivery requirements.') }}
                        </p>
                    </div>

                    <button type="button" @click="composerOpen = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="{{ __('Close') }}">
                        ×
                    </button>
                </div>

                <form @submit.prevent="submitRfq" class="space-y-6 p-6">

                    <div>
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ __('Material Information') }}
                        </h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Supplier') }} <span class="text-red-500">*</span>
                                <select x-model="form.supplier" required
                                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                    <option value="">{{ __('Select a supplier') }}</option>
                                    <option>ABC Textile Supplier</option>
                                    <option>Golden Thread &amp; Textile</option>
                                    <option>Myanmar Fabrics Ltd.</option>
                                    <option>Star Accessories</option>
                                    <option>Quality Trims &amp; Supply</option>
                                </select>
                            </label>

                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Material / Item') }} <span class="text-red-500">*</span>
                                <input type="text" x-model="form.item" maxlength="160" required
                                    placeholder="{{ __('e.g. Cotton Single Jersey Fabric') }}"
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </label>

                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Category') }}
                                <select x-model="form.category"
                                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                    <option>Fabric</option>
                                    <option>Accessories</option>
                                    <option>Thread</option>
                                    <option>Packaging</option>
                                    <option>Other</option>
                                </select>
                            </label>

                            <div class="grid grid-cols-2 gap-3">
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Quantity') }} <span class="text-red-500">*</span>
                                    <input type="number" min="1" step="1" x-model="form.quantity" required
                                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                </label>

                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Unit') }}
                                    <select x-model="form.unit"
                                        class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                        <option>yards</option>
                                        <option>meters</option>
                                        <option>pieces</option>
                                        <option>rolls</option>
                                        <option>kg</option>
                                        <option>boxes</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ __('Request Schedule') }}
                        </h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Quotation Deadline') }} <span class="text-red-500">*</span>
                                <input type="date" x-model="form.deadline" required
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </label>

                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Requested Delivery Date') }} <span class="text-red-500">*</span>
                                <input type="date" x-model="form.delivery_date" required
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </label>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ __('Delivery Information') }}
                        </h3>

                        <label class="block text-sm font-semibold text-slate-700">
                            {{ __('Delivery Address') }} <span class="text-red-500">*</span>
                            <textarea rows="3" x-model="form.delivery_address" maxlength="1000" required
                                placeholder="{{ __('Enter the complete delivery address') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </label>
                    </div>

                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ __('Commercial Terms') }}
                        </h3>

                        <label class="block text-sm font-semibold text-slate-700">
                            {{ __('Payment Preference') }}
                            <select x-model="form.payment_preference"
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                <option>Payment on Delivery</option>
                                <option>Full Advance</option>
                                <option>50% Advance, 50% on Delivery</option>
                                <option>Credit</option>
                                <option>Custom</option>
                            </select>
                        </label>
                    </div>

                    <div class="border-t border-slate-100 pt-5">
                        <label class="block text-sm font-semibold text-slate-700">
                            {{ __('Additional Notes') }}
                            <textarea rows="3" x-model="form.notes" maxlength="2000"
                                placeholder="{{ __('Tell the supplier about quality, packaging or delivery requirements') }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </label>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="composerOpen = false"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('Cancel') }}
                        </button>

                        <button type="submit"
                            class="rounded-xl bg-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                            {{ __('Submit RFQ') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>

        {{-- Toast Notification --}}
        <div x-show="toastVisible" x-cloak x-transition
            class="fixed bottom-5 right-5 z-[100] max-w-sm rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
            role="status" aria-live="polite" x-text="toast"></div>
    </div>
@endsection

@section('scripts')
    <script>
        window.rfqsPage = (initialRfqs) => ({
            rfqs: initialRfqs,
            search: '',
            statusFilter: 'All Statuses',
            composerOpen: false,
            detailsOpen: false,
            selectedRfq: null,
            selectedPaymentQuotation: null,
            paymentModalOpen: false,
            paymentRecordUrlTemplate: @js(route('rfqs.payment-records.store', ['id' => '__ID__'])),
            paymentSubmitting: false,
            paymentRecord: {
                amount: '',
                method: '',
                reference: '',
                date: '',
                file: null,
                fileName: '',
                preview: ''
            },
            toast: '',
            toastVisible: false,
            form: {
                supplier: '',
                item: '',
                category: 'Fabric',
                quantity: '',
                unit: 'yards',
                deadline: '',
                delivery_date: '',
                delivery_address: '',
                payment_preference: 'Payment on Delivery',
                notes: ''
            },
            rfqItems(rfq) {
                return rfq.items?.length ? rfq.items : [{
                    id: `legacy-${rfq.id}`,
                    name: rfq.item,
                    category: rfq.category,
                    quantity: rfq.quantity,
                    unit: rfq.unit,
                    amount: rfq.quotation_total_amount || rfq.total_amount,
                    colors: rfq.colors || []
                }];
            },
            get materialRequestCount() {
                return this.rfqs.reduce((total, rfq) => total + this.rfqItems(rfq).length, 0);
            },
            get filteredRfqs() {
                const keyword = this.search.toLowerCase().trim();

                const matchedRfqs = this.rfqs.filter(rfq => {
                    const matchesSearch = !keyword ||
                        (rfq.ref || '').toLowerCase().includes(keyword) ||
                        (rfq.supplier || '').toLowerCase().includes(keyword) ||
                        (rfq.item || '').toLowerCase().includes(keyword) ||
                        (rfq.items || []).some(item => (item.name || '').toLowerCase().includes(keyword)) ||
                        (rfq.category || '').toLowerCase().includes(keyword);

                    const matchesStatus = this.statusFilter === 'All Statuses' ||
                        rfq.status === this.statusFilter;

                    return matchesSearch && matchesStatus;
                });

                return matchedRfqs.flatMap(rfq => {
                    const items = this.rfqItems(rfq);

                    return items.map((lineItem, itemIndex) => ({
                        ...rfq,
                        lineItem,
                        _itemIndex: itemIndex,
                        _itemCount: items.length,
                        _rowKey: `${rfq.id}-${lineItem.id || itemIndex}`
                    }));
                });
            },
            get awaitingCount() {
                return this.rfqs.filter(rfq => rfq.status === 'Awaiting Quotations').length;
            },
            get receivedCount() {
                return this.rfqs.filter(rfq => rfq.status === 'Quotation Received').length;
            },
            formatDate(value) {
                if (!value) return '—';

                const date = new Date(value + 'T00:00:00');

                return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            },
            formatQuantity(quantity, unit) {
                return Number(quantity || 0).toLocaleString('en-US') + ' ' + (unit || '');
            },
            formatMoney(amount) {
                if (amount === null || amount === undefined || amount === '') {
                    return 'Supplier pricing unavailable';
                }

                return 'MMK ' + Number(amount).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },
            statusClass(status) {
                const classes = {
                    'Awaiting Quotations': 'bg-amber-50 text-amber-700 ring-amber-200',
                    'Quotation Received': 'bg-violet-50 text-violet-700 ring-violet-200',
                    'Partially Paid': 'bg-amber-50 text-amber-700 ring-amber-200',
                    'Payment Under Review': 'bg-blue-50 text-blue-700 ring-blue-200',
                    'Paid': 'bg-green-50 text-green-700 ring-green-200',
                    'Closed': 'bg-slate-100 text-slate-600 ring-slate-200'
                };

                return classes[status] || 'bg-slate-100 text-slate-600 ring-slate-200';
            },
            canDeleteRfq(rfq) {
                return Number(rfq?.quotation_count || 0) === 0 &&
                    !(rfq?.quotations || []).length &&
                    rfq?.status !== 'Paid';
            },
            availablePaymentAmount(quotation) {
                return Math.max(0, Number(quotation?.total_amount || 0)
                    - Number(quotation?.paid_amount || 0)
                    - Number(quotation?.pending_amount || 0));
            },
            canMakePayment(rfq) {
                return (rfq?.quotations || []).some(quotation =>
                    this.availablePaymentAmount(quotation) > 0.009
                );
            },
            resetFilters() {
                this.search = '';
                this.statusFilter = 'All Statuses';
            },
            openComposer() {
                this.form = {
                    supplier: '',
                    item: '',
                    category: 'Fabric',
                    quantity: '',
                    unit: 'yards',
                    deadline: '',
                    delivery_date: '',
                    delivery_address: '',
                    payment_preference: 'Payment on Delivery',
                    notes: ''
                };

                this.composerOpen = true;
            },
            openDetails(rfq) {
                this.selectedRfq = rfq;
                this.paymentModalOpen = false;
                this.paymentRecord = {
                    amount: '',
                    method: rfq.quotations?.[0]?.methods?.[0] || '',
                    reference: '',
                    date: new Date().toISOString().slice(0, 10),
                    fileName: '',
                    preview: ''
                };
                this.detailsOpen = true;
            },
            openPaymentModal() {
                if (!this.selectedRfq || !this.canMakePayment(this.selectedRfq)) {
                    this.showToast('A quotation must be received before making payment.');
                    return;
                }

                this.selectedPaymentQuotation = this.selectedRfq.quotations.find(quotation =>
                    this.availablePaymentAmount(quotation) > 0.009
                );
                this.paymentRecord.method = this.selectedPaymentQuotation?.methods?.[0] || '';

                this.paymentModalOpen = true;
            },
            closePaymentModal() {
                this.paymentModalOpen = false;
            },
            async submitPayment() {
                if (!this.paymentRecord.amount || Number(this.paymentRecord.amount) <= 0) {
                    this.showToast('Enter a valid payment amount.');
                    return;
                }

                if (!this.paymentRecord.method || !this.paymentRecord.date) {
                    this.showToast('Complete the payment method and date.');
                    return;
                }
                if (!this.paymentRecord.file) {
                    this.showToast('Upload the transaction screenshot.');
                    return;
                }
                const quotation = this.selectedPaymentQuotation;
                if (!quotation?.id) {
                    this.showToast('No supplier quotation is attached to this RFQ.');
                    return;
                }
                if (Number(this.paymentRecord.amount) > this.availablePaymentAmount(quotation) + 0.009) {
                    this.showToast('Payment exceeds the remaining balance.');
                    return;
                }
                if (this.paymentSubmitting) return;
                this.paymentSubmitting = true;
                const body = new FormData();
                body.append('quotation_id', quotation.id);
                body.append('amount', this.paymentRecord.amount);
                body.append('payment_method', this.paymentRecord.method);
                body.append('transaction_reference', this.paymentRecord.reference || '');
                body.append('paid_at', this.paymentRecord.date);
                body.append('screenshot', this.paymentRecord.file);
                try {
                    const url = this.paymentRecordUrlTemplate.replace('__ID__', encodeURIComponent(this.selectedRfq.id));
                    const response = await fetch(url, {
                        method: 'POST', credentials: 'same-origin', body,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        const message = Object.values(result.errors || {}).flat()[0];
                        throw new Error(message || result.message || 'Unable to save payment record.');
                    }
                    this.showToast(result.message || 'Payment record saved.');
                    quotation.pending_amount = Number(quotation.pending_amount || 0) + Number(this.paymentRecord.amount);
                    if (quotation.paid_amount > 0) {
                        quotation.payment_status = 'Partially Paid';
                        this.selectedRfq.status = 'Partially Paid';
                    } else {
                        quotation.payment_status = 'Payment Under Review';
                        this.selectedRfq.status = 'Payment Under Review';
                    }
                    this.paymentModalOpen = false;
                } catch (error) {
                    this.showToast(error.message || 'Unable to save payment record.');
                } finally {
                    this.paymentSubmitting = false;
                }
            },
            setPaymentScreenshot(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > 5 * 1024 * 1024) {
                    event.target.value = '';
                    this.showToast('Choose a PNG or JPG image up to 5 MB.');
                    return;
                }
                this.paymentRecord.fileName = file.name;
                this.paymentRecord.file = file;
                this.paymentRecord.preview = URL.createObjectURL(file);
            },


            async deleteRfq(rfq) {
                if (!rfq || !rfq.id) {
                    this.showToast('Invalid RFQ record.');
                    return;
                }

                if (!confirm('Are you sure you want to delete this RFQ?')) {
                    return;
                }

                const deleteUrl = @js(route('rfqs.destroy', ['id' => '__ID__']))
                    .replace('__ID__', encodeURIComponent(rfq.id));

                try {
                    const response = await fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ?.content ?? '',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.message || 'Unable to delete RFQ.');
                    }

                    this.rfqs = this.rfqs.filter(item => Number(item.id) !== Number(rfq.id));
                    this.detailsOpen = false;
                    this.selectedRfq = null;
                    this.showToast(result.message || 'RFQ deleted successfully.');
                } catch (error) {
                    this.showToast(error.message || 'Something went wrong while deleting RFQ.');
                }
            },


            submitRfq() {
                if (!this.form.supplier.trim() || !this.form.item.trim()) {
                    this.showToast('Select a supplier and enter the material requested.');
                    return;
                }

                if (!Number.isInteger(Number(this.form.quantity)) || Number(this.form.quantity) < 1) {
                    this.showToast('Enter a valid quantity.');
                    return;
                }
                if (!this.form.deadline || !this.form.delivery_date || !this.form.delivery_address.trim()) {
                    this.showToast('Complete the deadline and delivery information.');
                    return;
                }
                if (this.form.delivery_date < this.form.deadline) {
                    this.showToast('The requested delivery date must be on or after the quotation deadline.');
                    return;
                }
                const highestReference = this.rfqs.reduce((highest, rfq) => {
                    const match = (rfq.ref || '').match(/(\d+)$/);
                    return match ? Math.max(highest, Number(match[1])) : highest;
                }, 0);

                const nextNumber = highestReference + 1;

                const today = new Date();
                const localDate = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2,
            '0')}-${String(today.getDate()).padStart(2, '0')}`;

                const newRfq = {
                    id: Date.now(),
                    ref: 'RFQ-2026-' + String(nextNumber).padStart(4, '0'),
                    supplier: this.form.supplier.trim(),
                    date: localDate,
                    deadline: this.form.deadline,
                    item: this.form.item.trim(),
                    category: this.form.category,
                    quantity: Number(this.form.quantity),
                    unit: this.form.unit,
                    delivery_date: this.form.delivery_date,
                    delivery_address: this.form.delivery_address.trim(),
                    payment_preference: this.form.payment_preference,
                    notes: this.form.notes.trim(),
                    quotation_count: 0,
                    status: 'Awaiting Quotations'
                };

                this.rfqs.unshift(newRfq);
                this.composerOpen = false;
                this.showToast('RFQ submitted to ' + newRfq.supplier + '.');
            },
            showToast(message) {
                this.toast = message;
                this.toastVisible = true;
                setTimeout(() => this.toastVisible = false, 3000);
            }
        });
    </script>
@endsection
