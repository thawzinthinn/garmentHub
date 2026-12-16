@extends('layouts.app')

@section('title', 'Inventory Overview')

@section('content')
    <div x-data="ownerInventoryOverview(@js($inventoryOverview ?? ['materials' => [], 'movements' => [], 'summary' => ['total' => 0, 'low' => 0, 'out' => 0, 'in_stock' => 0]]))" class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-semibold text-violet-700">Business Overview / Inventory</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Inventory Overview</h1><p class="mt-2 text-sm text-slate-600">Monitor current raw-material balances, replenishment thresholds, and recent stock movements.</p></div>
            <a href="{{ route('role.low-stock-alerts.index', ['roleSlug' => $roleSlug]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-sm font-semibold text-violet-700 hover:bg-violet-50">View material requests</a>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">Tracked materials</p><p class="mt-2 text-3xl font-bold text-slate-900" x-text="summary.total"></p><p class="mt-1 text-xs text-slate-500">Raw materials in your business inventory</p></article>
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm"><p class="text-sm font-medium text-emerald-800">In stock</p><p class="mt-2 text-3xl font-bold text-emerald-950" x-text="summary.in_stock"></p><p class="mt-1 text-xs text-emerald-800">Above the reorder threshold</p></article>
            <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5 shadow-sm"><p class="text-sm font-medium text-amber-800">Low stock</p><p class="mt-2 text-3xl font-bold text-amber-950" x-text="summary.low"></p><p class="mt-1 text-xs text-amber-800">Below the reorder threshold</p></article>
            <article class="rounded-2xl border border-rose-100 bg-rose-50 p-5 shadow-sm"><p class="text-sm font-medium text-rose-800">Out of stock</p><p class="mt-2 text-3xl font-bold text-rose-950" x-text="summary.out"></p><p class="mt-1 text-xs text-rose-800">No available quantity</p></article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between"><div><h2 class="font-bold text-slate-900">Stock health</h2><p class="mt-1 text-sm text-slate-500">Available quantity compared with each material’s reorder threshold.</p></div><span class="text-xs text-slate-500">{{ count($inventoryOverview['materials'] ?? []) }} materials</span></div>
                <div class="mt-5 space-y-5">
                    <template x-for="item in healthItems" :key="item.id">
                        <div><div class="mb-2 flex items-center justify-between gap-4"><div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-800" x-text="item.name"></p><p class="mt-0.5 text-xs text-slate-500" x-text="item.category"></p></div><div class="shrink-0 text-right"><p class="text-sm font-bold tabular-nums text-slate-900"><span x-text="formatQuantity(item.quantity)"></span> <span class="text-xs font-medium text-slate-500" x-text="item.unit"></span></p><p class="text-xs text-slate-500">Reorder at <span x-text="formatQuantity(item.minimum)"></span></p></div></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full" :class="item.status === 'Out of Stock' ? 'bg-rose-500' : (item.status === 'Low Stock' ? 'bg-amber-500' : 'bg-emerald-500')" :style="`width:${stockPercent(item)}%`"></div></div></div>
                    </template>
                    <div x-show="healthItems.length === 0" class="rounded-xl border border-dashed border-slate-200 px-4 py-10 text-center"><p class="font-semibold text-slate-800">No inventory balances yet</p><p class="mt-1 text-sm text-slate-500">Accepted goods receipts will create business raw-material balances.</p></div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div><h2 class="font-bold text-slate-900">Stock status breakdown</h2><p class="mt-1 text-sm text-slate-500">Materials grouped by current availability.</p></div>
                <div class="mt-6 space-y-5">
                    <template x-for="row in statusRows" :key="row.label"><div><div class="mb-1.5 flex justify-between text-sm"><span class="text-slate-600" x-text="row.label"></span><span class="font-semibold text-slate-900" x-text="row.count"></span></div><div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full" :class="row.color" :style="`width:${summary.total ? row.count * 100 / summary.total : 0}%`"></div></div></div></template>
                </div>
                <div class="mt-7 rounded-xl border border-violet-100 bg-violet-50 p-4"><p class="text-sm font-semibold text-violet-900">Need to replenish?</p><p class="mt-1 text-xs leading-5 text-violet-800">Employee material requests and their due dates are collected in Material Requests.</p><a href="{{ route('role.low-stock-alerts.index', ['roleSlug' => $roleSlug]) }}" class="mt-3 inline-flex text-sm font-semibold text-violet-800 hover:text-violet-950">Review material requests →</a></div>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"><div><h2 class="font-bold text-slate-900">Raw-material balances</h2><p class="mt-1 text-sm text-slate-500">Current stock and reorder points for your business.</p></div><div class="flex flex-col gap-2 sm:flex-row"><input type="search" x-model="search" placeholder="Search name or code" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100"><select x-model="statusFilter" class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-violet-500 focus:outline-none"><option value="all">All statuses</option><option value="In Stock">In stock</option><option value="Low Stock">Low stock</option><option value="Out of Stock">Out of stock</option></select></div></header>
            <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Material</th><th class="px-5 py-3 font-semibold">Category</th><th class="px-5 py-3 font-semibold">Available</th><th class="px-5 py-3 font-semibold">Reorder level</th><th class="px-5 py-3 font-semibold">Status</th></tr></thead><tbody class="divide-y divide-slate-100">
                <template x-for="item in filteredMaterials" :key="item.id"><tr class="hover:bg-slate-50"><td class="px-5 py-4"><p class="font-semibold text-slate-900" x-text="item.name"></p><p class="mt-0.5 text-xs text-slate-500" x-text="item.code"></p></td><td class="px-5 py-4 text-slate-600" x-text="item.category"></td><td class="px-5 py-4 font-semibold tabular-nums text-slate-900"><span x-text="formatQuantity(item.quantity)"></span> <span class="text-xs font-medium text-slate-500" x-text="item.unit"></span></td><td class="px-5 py-4 text-slate-600"><span x-text="formatQuantity(item.minimum)"></span> <span x-text="item.unit"></span></td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="item.status === 'Out of Stock' ? 'bg-rose-50 text-rose-700' : (item.status === 'Low Stock' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700')" x-text="item.status"></span></td></tr></template>
                <tr x-show="filteredMaterials.length === 0"><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">No materials match your search.</td></tr>
            </tbody></table></div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-100 px-5 py-4 sm:px-6"><h2 class="font-bold text-slate-900">Recent stock movements</h2><p class="mt-1 text-sm text-slate-500">Goods receipts, replacement deliveries, and production material usage.</p></header>
            <div class="overflow-x-auto"><table class="w-full min-w-[800px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Date</th><th class="px-5 py-3 font-semibold">Material</th><th class="px-5 py-3 font-semibold">Reference</th><th class="px-5 py-3 font-semibold">Movement</th><th class="px-5 py-3 font-semibold">Quantity</th><th class="px-5 py-3 font-semibold">Source</th></tr></thead><tbody class="divide-y divide-slate-100">
                <template x-for="movement in movements" :key="movement.id"><tr><td class="px-5 py-4 text-slate-600" x-text="movement.date"></td><td class="px-5 py-4 font-medium text-slate-800" x-text="movement.material"></td><td class="px-5 py-4 text-slate-600" x-text="movement.reference"></td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="movement.type === 'Used' ? 'bg-blue-50 text-blue-700' : (movement.type === 'Replacement' ? 'bg-violet-50 text-violet-700' : 'bg-emerald-50 text-emerald-700')" x-text="movement.type"></span></td><td class="px-5 py-4 font-semibold tabular-nums" :class="movement.type === 'Used' ? 'text-blue-700' : 'text-emerald-700'"><span x-text="movement.type === 'Used' ? '−' : '+'"></span><span x-text="formatQuantity(movement.quantity)"></span></td><td class="px-5 py-4 text-slate-600" x-text="movement.counterparty"></td></tr></template>
                <tr x-show="movements.length === 0"><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">No stock movements have been recorded yet.</td></tr>
            </tbody></table></div>
        </section>
    </div>

    <script>
        function ownerInventoryOverview(data) {
            return {
                materials: data.materials || [],
                movements: data.movements || [],
                summary: data.summary || { total: 0, low: 0, out: 0, in_stock: 0 },
                search: '',
                statusFilter: 'all',
                get statusRows() {
                    return [
                        { label: 'In stock', count: this.summary.in_stock, color: 'bg-emerald-500' },
                        { label: 'Low stock', count: this.summary.low, color: 'bg-amber-500' },
                        { label: 'Out of stock', count: this.summary.out, color: 'bg-rose-500' },
                    ];
                },
                get healthItems() {
                    return [...this.materials].sort((a, b) => a.quantity - b.quantity).slice(0, 6);
                },
                get filteredMaterials() {
                    const term = this.search.trim().toLowerCase();
                    return this.materials.filter(item =>
                        (!term || item.name.toLowerCase().includes(term) || item.code.toLowerCase().includes(term)) &&
                        (this.statusFilter === 'all' || item.status === this.statusFilter)
                    );
                },
                stockPercent(item) {
                    const maximum = Math.max(Number(item.maximum) || 0, Number(item.minimum) || 0, 1);
                    return Math.min(100, Math.max(item.quantity > 0 ? 3 : 0, item.quantity / maximum * 100));
                },
                formatQuantity(value) {
                    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 3 }).format(Number(value) || 0);
                },
            };
        }
    </script>
@endsection
