@extends('layouts.app')

@section('title', __('My RFQs'))

@section('content')
    @php
        $sentRfqs = isset($ownerRfqs) ? $ownerRfqs : collect();
    @endphp

    <div x-data="{
        rfqs: @js($sentRfqs),
        search: '',
        statusFilter: 'All Statuses',
        composerOpen: false,
        detailsOpen: false,
        selectedRfq: null,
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
            description: '',
            specifications: '',
            payment_preference: 'Payment on Delivery',
            notes: ''
        },
        get filteredRfqs() {
            const keyword = this.search.toLowerCase().trim();
            return this.rfqs.filter(rfq => {
                const matchesSearch = !keyword ||
                    rfq.ref.toLowerCase().includes(keyword) ||
                    rfq.supplier.toLowerCase().includes(keyword) ||
                    rfq.item.toLowerCase().includes(keyword) ||
                    rfq.category.toLowerCase().includes(keyword);
                const matchesStatus = this.statusFilter === 'All Statuses' ||
                    rfq.status === this.statusFilter;
                return matchesSearch && matchesStatus;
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
            return Number(quantity || 0).toLocaleString('en-US') + ' ' + unit;
        },
        statusClass(status) {
            const classes = {
                'Awaiting Quotations': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Quotation Received': 'bg-violet-50 text-violet-700 ring-violet-200',
                'Closed': 'bg-slate-100 text-slate-600 ring-slate-200'
            };
            return classes[status] || 'bg-slate-100 text-slate-600 ring-slate-200';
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
                description: '',
                specifications: '',
                payment_preference: 'Payment on Delivery',
                notes: ''
            };
            this.composerOpen = true;
        },
        openDetails(rfq) {
            this.selectedRfq = rfq;
            this.detailsOpen = true;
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
                const match = rfq.ref.match(/(\d+)$/);
                return match ? Math.max(highest, Number(match[1])) : highest;
            }, 0);
            const nextNumber = highestReference + 1;
            const newRfq = {
                id: Date.now(),
                ref: 'RFQ-2026-' + String(nextNumber).padStart(4, '0'),
                supplier: this.form.supplier.trim(),
                date: new Date().toISOString().slice(0, 10),
                deadline: this.form.deadline,
                item: this.form.item.trim(),
                category: this.form.category,
                quantity: Number(this.form.quantity),
                unit: this.form.unit,
                description: this.form.description.trim(),
                specifications: this.form.specifications.trim(),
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
    }" class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold text-violet-700">{{ __('Procurement & Suppliers') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ __('My RFQs') }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Create material requests and send them to suppliers for quotation.') }}
                </p>
            </div>
            <a href="{{ route('role.module', ['roleSlug' => $roleSlug, 'module' => 'supplier-marketplace']) }}"
                class="inline-flex items-center justify-center rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-violet-700">
                {{ __('Create New RFQ') }}
            </a>
        </header>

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

        <div class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('RFQ Process') }}</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-4">
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">1</span>
                    <div><p class="text-sm font-semibold text-slate-800">{{ __('Create RFQ') }}</p><p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Enter material requirements.') }}</p></div>
                </div>
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">2</span>
                    <div><p class="text-sm font-semibold text-slate-800">{{ __('Send to Supplier') }}</p><p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Submit the request to one supplier.') }}</p></div>
                </div>
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">3</span>
                    <div><p class="text-sm font-semibold text-slate-800">{{ __('Review Quotations') }}</p><p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Compare supplier prices and terms.') }}</p></div>
                </div>
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-700">4</span>
                    <div><p class="text-sm font-semibold text-slate-800">{{ __('Create Purchase Order') }}</p><p class="mt-1 text-xs leading-5 text-slate-500">{{ __('Proceed after accepting a quote.') }}</p></div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 lg:flex-row">
                <input type="search" x-model.debounce.250ms="search"
                    placeholder="{{ __('Search RFQ, supplier or material...') }}"
                    class="w-full flex-1 rounded-xl border border-slate-200 py-3 px-4 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                <select x-model="statusFilter"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                    <option value="All Statuses">{{ __('All Statuses') }}</option>
                    <option value="Awaiting Quotations">{{ __('Awaiting Quotations') }}</option>
                    <option value="Quotation Received">{{ __('Quotation Received') }}</option>
                    <option value="Closed">{{ __('Closed') }}</option>
                </select>
                <button type="button" @click="resetFilters()"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    {{ __('Reset') }}
                </button>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">{{ __('Submitted RFQs') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Track requests sent to suppliers and the quotations received.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">{{ __('RFQ / Material') }}</th>
                            <th class="px-5 py-4">{{ __('Supplier') }}</th>
                            <th class="px-5 py-4">{{ __('Quantity') }}</th>
                            <th class="px-5 py-4">{{ __('Quotation Deadline') }}</th>
                            <th class="px-5 py-4">{{ __('Status') }}</th>
                            <th class="px-5 py-4 text-right">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="rfq in filteredRfqs" :key="rfq.id">
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-violet-700" x-text="rfq.ref"></p>
                                    <p class="mt-1 font-medium text-slate-800" x-text="rfq.item"></p>
                                    <p class="mt-1 text-xs text-slate-500" x-text="rfq.category"></p>
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-800" x-text="rfq.supplier"></td>
                                <td class="px-5 py-4 text-slate-700" x-text="formatQuantity(rfq.quantity, rfq.unit)"></td>
                                <td class="px-5 py-4 text-slate-700" x-text="formatDate(rfq.deadline)"></td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="statusClass(rfq.status)" x-text="rfq.status"></span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <button type="button" @click="openDetails(rfq)"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        {{ __('View Details') }}
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredRfqs.length === 0">
                            <td colspan="6" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-700">{{ __('No RFQs found') }}</p>
                                <a href="{{ route('role.module', ['roleSlug' => $roleSlug, 'module' => 'supplier-marketplace']) }}"
                                    class="mt-3 inline-block text-sm font-semibold text-violet-700">{{ __('Create an RFQ') }}</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <template x-if="selectedRfq">
            <div x-show="detailsOpen" x-cloak class="fixed inset-0 z-50">
                <div class="absolute inset-0 bg-slate-950/50" @click="detailsOpen = false"></div>
                <aside class="absolute right-0 top-0 h-full w-full max-w-xl overflow-y-auto bg-white shadow-xl">
                    <div class="sticky top-0 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-violet-700" x-text="selectedRfq.ref"></p>
                            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ __('RFQ Details') }}</h2>
                        </div>
                        <button type="button" @click="detailsOpen = false" class="text-2xl text-slate-400 hover:text-slate-700" aria-label="{{ __('Close') }}">×</button>
                    </div>
                    <div class="space-y-5 p-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ __('Supplier') }}</p><p class="mt-1 font-semibold text-slate-900" x-text="selectedRfq.supplier"></p></div>
                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ __('Status') }}</p><p class="mt-1 font-semibold text-slate-900" x-text="selectedRfq.status"></p></div>
                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ __('Material') }}</p><p class="mt-1 font-semibold text-slate-900" x-text="selectedRfq.item"></p></div>
                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ __('Quantity') }}</p><p class="mt-1 font-semibold text-slate-900" x-text="formatQuantity(selectedRfq.quantity, selectedRfq.unit)"></p></div>
                        </div>
                        <div class="space-y-3 rounded-xl border border-slate-200 p-4">
                            <div><p class="text-xs text-slate-500">{{ __('Description') }}</p><p class="mt-1 text-sm text-slate-800" x-text="selectedRfq.description || '—'"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Specifications') }}</p><p class="mt-1 text-sm text-slate-800" x-text="selectedRfq.specifications || '—'"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Quotation Deadline') }}</p><p class="mt-1 text-sm font-semibold text-slate-800" x-text="formatDate(selectedRfq.deadline)"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Requested Delivery Date') }}</p><p class="mt-1 text-sm font-semibold text-slate-800" x-text="formatDate(selectedRfq.delivery_date)"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Delivery Address') }}</p><p class="mt-1 text-sm text-slate-800" x-text="selectedRfq.delivery_address"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Payment Preference') }}</p><p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedRfq.payment_preference"></p></div>
                            <div><p class="text-xs text-slate-500">{{ __('Additional Notes') }}</p><p class="mt-1 text-sm text-slate-800" x-text="selectedRfq.notes || '—'"></p></div>
                        </div>
                    </div>
                </aside>
            </div>
        </template>

        <div x-show="composerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
            @keydown.escape.window="composerOpen = false" @click.self="composerOpen = false">
            <section class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-xl">
                <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">{{ __('New request') }}</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">{{ __('Create RFQ') }}</h2>
                    </div>
                    <button type="button" @click="composerOpen = false" class="text-2xl text-slate-400 hover:text-slate-700" aria-label="{{ __('Close') }}">×</button>
                </div>

                <form @submit.prevent="submitRfq" class="space-y-5 p-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Supplier') }} <span class="text-red-500">*</span>
                            <select x-model="form.supplier" required
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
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
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Category') }}
                            <select x-model="form.category"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                <option>Fabric</option><option>Accessories</option><option>Thread</option><option>Packaging</option><option>Other</option>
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
                                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                    <option>yards</option><option>meters</option><option>pieces</option><option>rolls</option><option>kg</option><option>boxes</option>
                                </select>
                            </label>
                        </div>
                    </div>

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

                    <label class="block text-sm font-semibold text-slate-700">
                        {{ __('Delivery Address') }} <span class="text-red-500">*</span>
                        <textarea rows="2" x-model="form.delivery_address" maxlength="1000" required
                            placeholder="{{ __('Enter the complete delivery address') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Description') }}
                            <textarea rows="3" x-model="form.description" maxlength="1000"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </label>
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('Specifications') }}
                            <textarea rows="3" x-model="form.specifications" maxlength="1000"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </label>
                    </div>

                    <label class="block text-sm font-semibold text-slate-700">
                        {{ __('Payment Preference') }}
                        <select x-model="form.payment_preference"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            <option>Payment on Delivery</option>
                            <option>Full Advance</option>
                            <option>50% Advance, 50% on Delivery</option>
                            <option>Credit</option>
                            <option>Custom</option>
                        </select>
                    </label>

                    <label class="block text-sm font-semibold text-slate-700">
                        {{ __('Additional Notes') }}
                        <textarea rows="3" x-model="form.notes" maxlength="2000"
                            placeholder="{{ __('Tell the supplier about quality, packaging or delivery requirements') }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </label>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="composerOpen = false"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-700">
                            {{ __('Submit RFQ') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <div x-show="toastVisible" x-cloak x-transition
            class="fixed bottom-5 right-5 z-[60] rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
            role="status" aria-live="polite" x-text="toast"></div>
    </div>
@endsection
