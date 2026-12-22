@extends('layouts.app')

@section('title', 'Sales Records')
@section('description', 'Track and manage your business sales.')

@section('content')
    <div x-data="salesPage(@js($sales ?? []), @js($finishedGoodsVariants ?? []))" class="space-y-6">

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
        @endif

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Sales Records</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage sales transactions and monitor your business revenue.
                </p>
            </div>

            <button @click="openAddModal()"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                <span class="text-lg">+</span>
                Record New Sale
            </button>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Sales</p>
                <h2 class="mt-3 text-2xl font-bold text-slate-900" x-text="sales.length"></h2>
                <p class="mt-2 text-xs text-slate-400">All recorded transactions</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Revenue</p>
                <h2 class="mt-3 text-2xl font-bold text-slate-900" x-text="formatCurrency(totalRevenue)"></h2>
                <p class="mt-2 text-xs text-slate-400">Based on recorded sales</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Completed Sales</p>
                <h2 class="mt-3 text-2xl font-bold text-emerald-600" x-text="completedCount"></h2>
                <p class="mt-2 text-xs text-slate-400">Successfully completed</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Pending Sales</p>
                <h2 class="mt-3 text-2xl font-bold text-amber-600" x-text="pendingCount"></h2>
                <p class="mt-2 text-xs text-slate-400">Awaiting completion</p>
            </div>
        </div>

        {{-- Sales Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Filters --}}
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">All Sales</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your sales transactions.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="text" x-model="search" placeholder="Search sale, customer..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">

                    <select x-model="statusFilter"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">
                        <option value="all">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Sale ID</th>
                            <th class="px-5 py-4">Customer</th>
                            <th class="px-5 py-4">Sale Date</th>
                            <th class="px-5 py-4">Items</th>
                            <th class="px-5 py-4">Total Amount</th>
                            <th class="px-5 py-4">Payment</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="sale in filteredSales" :key="sale.id">
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-blue-700"
                                    x-text="sale.saleNumber"></td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-medium text-slate-900" x-text="sale.customer"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600" x-text="sale.date"></td>

                                <td class="px-5 py-4 text-slate-600" x-text="sale.items"></td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900"
                                    x-text="formatCurrency(sale.amount)"></td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600" x-text="sale.payment"></td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-emerald-50 text-emerald-700': sale.status === 'completed',
                                            'bg-amber-50 text-amber-700': sale.status === 'pending',
                                            'bg-red-50 text-red-700': sale.status === 'cancelled'
                                        }"
                                        x-text="sale.status.charAt(0).toUpperCase() + sale.status.slice(1)"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <button @click="viewSale(sale)"
                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredSales.length === 0">
                            <td colspan="8" class="px-5 py-12 text-center">
                                <p class="font-medium text-slate-700">No sales found</p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4 text-sm text-slate-500">
                Showing <span class="font-semibold text-slate-700" x-text="filteredSales.length"></span>
                sales records
            </div>
        </div>

        {{-- View Sale Modal --}}
        <div x-show="showDetails" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="showDetails = false" @keydown.escape.window="showDetails = false">

            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="text-lg font-bold text-slate-900">Sale Details</h2>
                    <button @click="showDetails = false" class="text-xl text-slate-400 hover:text-slate-700">
                        &times;
                    </button>
                </div>

                <template x-if="selectedSale">
                    <div class="mt-5 space-y-4">
                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Sale ID</span>
                            <span class="text-sm font-semibold text-blue-700" x-text="selectedSale.saleNumber"></span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Customer</span>
                            <span class="text-sm font-medium text-slate-900" x-text="selectedSale.customer"></span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Sale Date</span>
                            <span class="text-sm text-slate-900" x-text="selectedSale.date"></span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Items</span>
                            <span class="text-sm text-slate-900" x-text="selectedSale.items"></span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Payment Method</span>
                            <span class="text-sm text-slate-900" x-text="selectedSale.payment"></span>
                        </div>

                        <div class="flex justify-between border-t border-slate-100 pt-4">
                            <span class="font-semibold text-slate-700">Total Amount</span>
                            <span class="text-lg font-bold text-blue-700"
                                x-text="formatCurrency(selectedSale.amount)"></span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">Status</span>
                            <span class="text-sm font-semibold text-slate-900"
                                x-text="selectedSale.status.charAt(0).toUpperCase() + selectedSale.status.slice(1)"></span>
                        </div>
                    </div>
                </template>

                <div class="mt-6 flex justify-end">
                    <button @click="showDetails = false"
                        class="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                        Close
                    </button>
                </div>
            </div>
        </div>

        {{-- Add Sale Modal --}}
        <div x-show="showAddModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4"
            @click.self="showAddModal = false" @keydown.escape.window="showAddModal = false">

            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="text-lg font-bold text-slate-900">Record New Sale</h2>
                    <button @click="showAddModal = false" class="text-xl text-slate-400">&times;</button>
                </div>

                <form method="POST" action="{{ route('role.sales.store', ['roleSlug' => $roleSlug]) }}" class="mt-5 space-y-4">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $errors->first() }}</div>
                    @endif

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Customer Name</label>
                        <input name="customer_name" value="{{ old('customer_name') }}" required type="text" maxlength="180"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                            placeholder="Enter customer name">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Finished Goods Product</label>
                        <select name="stock_key" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            <option value="">Select available product</option>
                            @foreach ($finishedGoodsVariants ?? [] as $variant)
                                <option value="{{ $variant['id'] }}" @selected(old('stock_key') === $variant['id'])>
                                    {{ $variant['label'] }} · {{ number_format($variant['stock'], 3) }} in stock
                                </option>
                            @endforeach
                        </select>
                        @if (empty($finishedGoodsVariants))
                            <p class="mt-1 text-xs text-amber-700">No accepted finished goods are currently available for sale.</p>
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Quantity</label>
                        <input name="quantity" value="{{ old('quantity', 1) }}" required min="0.001" step="0.001" type="number"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Total Amount (MMK)</label>
                        <input name="total_amount" value="{{ old('total_amount') }}" required min="0.01" step="0.01" type="number"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                            placeholder="Enter total amount">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Payment Method</label>
                        <select name="payment_method" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            <option value="">Select payment method</option>
                            <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                            <option value="bank-transfer" @selected(old('payment_method') === 'bank-transfer')>Bank Transfer</option>
                            <option value="mobile-wallet" @selected(old('payment_method') === 'mobile-wallet')>Mobile Wallet</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending</option>
                            <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                            <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button type="button" @click="showAddModal = false"
                            class="cancel-button rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>

                        <button type="submit" @disabled(empty($finishedGoodsVariants))
                            class="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                            Save Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Toast --}}
        <div x-show="toast" x-cloak x-transition
            class="fixed bottom-6 right-6 z-[60] rounded-xl bg-slate-900 px-5 py-3 text-sm font-medium text-white shadow-lg"
            x-text="toast"></div>
    </div>

    <script>
        function salesPage(initialSales, finishedGoodsVariants) {
            return {
                search: '',
                statusFilter: 'all',
                showDetails: false,
                showAddModal: {{ $errors->any() ? 'true' : 'false' }},
                selectedSale: null,
                sales: initialSales,
                finishedGoodsVariants,

                get filteredSales() {
                    return this.sales.filter(sale => {
                        const keyword = this.search.toLowerCase();

                        const matchesSearch =
                            sale.saleNumber.toLowerCase().includes(keyword) ||
                            sale.customer.toLowerCase().includes(keyword);

                        const matchesStatus =
                            this.statusFilter === 'all' ||
                            sale.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                get totalRevenue() {
                    return this.sales
                        .filter(sale => sale.status === 'completed')
                        .reduce((total, sale) => total + Number(sale.amount), 0);
                },

                get completedCount() {
                    return this.sales.filter(sale => sale.status === 'completed').length;
                },

                get pendingCount() {
                    return this.sales.filter(sale => sale.status === 'pending').length;
                },

                formatCurrency(amount) {
                    return 'MMK ' + Number(amount).toLocaleString('en-US');
                },

                viewSale(sale) {
                    this.selectedSale = sale;
                    this.showDetails = true;
                },

                openAddModal() {
                    this.showAddModal = true;
                },
            };
        }
    </script>
@endsection
