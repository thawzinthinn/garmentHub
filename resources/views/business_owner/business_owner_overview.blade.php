@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? __('morning') : ($hour < 18 ? __('afternoon') : __('evening'));
    $firstName = explode(' ', auth()->user()->name)[0];
    $money = fn ($value) => number_format($value) . ' MMK';
    $moduleUrl = fn (string $module) => route('role.module', [
        'roleSlug' => $roleSlugs[$activeRole->id],
        'module' => $module,
    ]);

    $salesMonths = [
        ['month' => 'Jan', 'sales' => 8.2, 'purchases' => 5.4],
        ['month' => 'Feb', 'sales' => 10.6, 'purchases' => 6.8],
        ['month' => 'Mar', 'sales' => 12.1, 'purchases' => 7.2],
        ['month' => 'Apr', 'sales' => 9.8, 'purchases' => 6.1],
        ['month' => 'May', 'sales' => 13.4, 'purchases' => 8.6],
        ['month' => 'Jun', 'sales' => 14.6, 'purchases' => 9.1],
        ['month' => 'Jul', 'sales' => 12.8, 'purchases' => 7.9],
        ['month' => 'Aug', 'sales' => 15.2, 'purchases' => 9.8],
        ['month' => 'Sep', 'sales' => 13.9, 'purchases' => 8.4],
        ['month' => 'Oct', 'sales' => 16.1, 'purchases' => 10.2],
        ['month' => 'Nov', 'sales' => 17.4, 'purchases' => 11.1],
        ['month' => 'Dec', 'sales' => 18.5, 'purchases' => 11.8],
    ];
    $maxChart = 20;

    $purchaseOrders = [
        ['id' => 'PO-2026-081', 'supplier' => 'Golden Textile Co.', 'date' => 'Nov 12', 'amount' => 2500000, 'status' => 'Received'],
        ['id' => 'PO-2026-080', 'supplier' => 'Myanmar Fabrics Ltd.', 'date' => 'Nov 10', 'amount' => 1850000, 'status' => 'Pending'],
        ['id' => 'PO-2026-079', 'supplier' => 'Star Accessories', 'date' => 'Nov 08', 'amount' => 750000, 'status' => 'Processing'],
    ];

    $statusClasses = [
        'Received' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'Pending' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'Processing' => 'bg-violet-50 text-violet-700 ring-violet-100',
    ];

    $inventory = [
        ['label' => 'In Stock', 'value' => 258, 'color' => 'bg-emerald-500', 'text' => 'text-emerald-600'],
        ['label' => 'Low Stock', 'value' => 128, 'color' => 'bg-amber-400', 'text' => 'text-amber-600'],
        ['label' => 'Out of Stock', 'value' => 70, 'color' => 'bg-rose-500', 'text' => 'text-rose-600'],
    ];
    $inventoryTotal = array_sum(array_column($inventory, 'value'));
@endphp

<div class="space-y-6">
    <section class="relative isolate overflow-hidden rounded-2xl bg-[#24143f] px-6 py-8 text-white sm:px-8">
        <div class="absolute -right-16 -top-16 -z-10 h-64 w-64 rounded-full bg-violet-600/40 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 -z-10 h-56 w-56 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">
                    {{ __('Good') }} {{ $greeting }}, {{ $firstName }}
                </h1>
                <p class="mt-2 text-sm text-violet-100/70">{{ __("Welcome back! Here's an overview of your garment business.") }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('view purchase orders')
                    <a href="{{ $moduleUrl('purchase-orders') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-violet-900 shadow-lg shadow-violet-950/40 transition hover:-translate-y-0.5">
                        + {{ __('New purchase order') }}
                    </a>
                @endcan
                @can('view sales')
                    <a href="{{ $moduleUrl('sales') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                        {{ __('Record a sale') }}
                    </a>
                @endcan
                @can('view supplier marketplace')
                    <a href="{{ $moduleUrl('supplier-marketplace') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                        {{ __('Find suppliers') }}
                    </a>
                @endcan
            </div>
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @can('view purchase orders')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Total Purchases') }}</p>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $money(12850000) }}</p>
                <p class="mt-3 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">↑ 8.2% <span class="text-slate-500">{{ __('vs last month') }}</span></p>
            </article>
        @endcan
        @can('view sales')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Total Sales Recorded') }}</p>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $money(18450000) }}</p>
                <p class="mt-3 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">↑ 12.5% <span class="text-slate-500">{{ __('vs last month') }}</span></p>
            </article>
        @endcan
        @can('view payments')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Pending Payments') }}</p>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $money(3250000) }}</p>
                <p class="mt-3 inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">5 <span class="text-slate-500">{{ __('pending') }}</span></p>
            </article>
        @endcan
        @can('view inventory')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Inventory Value') }}</p>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $money(9680000) }}</p>
                <p class="mt-3 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">↑ 4.6% <span class="text-slate-500">{{ __('vs last month') }}</span></p>
            </article>
        @endcan
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(18rem,0.85fr)]">
        @canany(['view sales', 'view purchase orders'])
            <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="sales-purchases-heading">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="h-8 w-1 rounded-full bg-violet-600"></span>
                        <div>
                            <h2 id="sales-purchases-heading" class="text-sm font-semibold text-slate-900">{{ __('Sales & Purchase Overview') }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ __('Monthly performance, in millions') }} (MMK)</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-violet-600"></span>{{ __('Sales') }}</span>
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-fuchsia-300"></span>{{ __('Purchases') }}</span>
                    </div>
                </div>

                <div class="mt-8 flex h-56 items-end gap-2 sm:gap-3">
                    @foreach ($salesMonths as $month)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <div class="flex h-full w-full items-end justify-center gap-1">
                                <div class="w-1/3 max-w-3 rounded-t bg-violet-600 transition hover:bg-violet-700" style="height: {{ round($month['sales'] / $maxChart * 100) }}%"></div>
                                <div class="w-1/3 max-w-3 rounded-t bg-fuchsia-300 transition hover:bg-fuchsia-400" style="height: {{ round($month['purchases'] / $maxChart * 100) }}%"></div>
                            </div>
                            <span class="text-[10px] text-slate-500">{{ $month['month'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endcanany

        @can('view inventory')
            <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="inventory-overview-heading">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-emerald-500"></span>
                    <div>
                        <h2 id="inventory-overview-heading" class="text-sm font-semibold text-slate-900">{{ __('Inventory Overview') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $inventoryTotal }} {{ __('tracked items') }}</p>
                    </div>
                </div>

                <div class="mt-6 flex h-3 overflow-hidden rounded-full bg-slate-100">
                    @foreach ($inventory as $item)
                        <div class="{{ $item['color'] }}" style="width: {{ round($item['value'] / $inventoryTotal * 100) }}%"></div>
                    @endforeach
                </div>

                <ul class="mt-6 space-y-3">
                    @foreach ($inventory as $item)
                        <li class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2 text-slate-700">
                                <span class="h-2.5 w-2.5 rounded-full {{ $item['color'] }}"></span>{{ $item['label'] }}
                            </span>
                            <span class="font-semibold {{ $item['text'] }}">{{ number_format($item['value']) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <p class="font-semibold">{{ __('Stock attention needed') }}</p>
                    <p class="mt-0.5 text-xs">{{ __(':count items are currently out of stock.', ['count' => 70]) }}</p>
                </div>
            </section>
        @endcan
    </div>

    @can('view purchase orders')
        <section class="overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm" aria-labelledby="recent-orders-heading">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-violet-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-violet-600"></span>
                    <div>
                        <h2 id="recent-orders-heading" class="text-sm font-semibold text-slate-900">{{ __('Recent Purchase Orders') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('Latest procurement activity') }}</p>
                    </div>
                </div>
                <a href="{{ $moduleUrl('purchase-orders') }}" class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100">{{ __('View all') }} →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] text-left">
                    <thead class="bg-violet-50/60">
                        <tr class="text-xs uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3 font-semibold sm:px-6">{{ __('Order ID') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Supplier') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Date') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Amount') }}</th>
                            <th class="px-5 py-3 text-right font-semibold sm:px-6">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-violet-50">
                        @foreach ($purchaseOrders as $order)
                            <tr class="hover:bg-violet-50/40">
                                <td class="px-5 py-3.5 text-sm font-medium text-slate-900 sm:px-6">{{ $order['id'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-700">{{ $order['supplier'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-500">{{ $order['date'] }}</td>
                                <td class="px-5 py-3.5 text-sm font-semibold text-slate-900">{{ $money($order['amount']) }}</td>
                                <td class="px-5 py-3.5 text-right sm:px-6">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $statusClasses[$order['status']] }}">{{ __($order['status']) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endcan

    <div class="grid gap-6 lg:grid-cols-2">
        @can('view manufacturing')
            <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="manufacturing-heading">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="h-8 w-1 rounded-full bg-fuchsia-500"></span>
                        <div>
                            <h2 id="manufacturing-heading" class="text-sm font-semibold text-slate-900">{{ __('Manufacturing Overview') }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ __('Current production activity') }}</p>
                        </div>
                    </div>
                    <a href="{{ $moduleUrl('manufacturing') }}" class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100">{{ __('View all') }} →</a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-violet-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-violet-700">{{ __('Active Production') }}</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">06</p>
                        <p class="mt-1 text-xs text-slate-500">{{ __('Ongoing orders') }}</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">{{ __('Completed Production') }}</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">24</p>
                        <p class="mt-1 text-xs text-slate-500">{{ __('This month') }}</p>
                    </div>
                </div>
            </section>
        @endcan

        <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('Business performance at a glance') }}</h2>
            <p class="mt-1 text-xs text-slate-500">{{ __('Keep track of procurement, inventory, sales, and production in one place.') }}</p>

            <div class="mt-6 grid grid-cols-3 gap-3">
                @can('view customers')
                    <div class="rounded-xl border border-slate-100 p-3 text-center">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Customers') }}</p>
                        <p class="mt-1 text-xl font-semibold text-slate-900">86</p>
                    </div>
                @endcan
                @can('view supplier marketplace')
                    <div class="rounded-xl border border-slate-100 p-3 text-center">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Suppliers') }}</p>
                        <p class="mt-1 text-xl font-semibold text-slate-900">32</p>
                    </div>
                @endcan
                @can('view employees')
                    <div class="rounded-xl border border-slate-100 p-3 text-center">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Employees') }}</p>
                        <p class="mt-1 text-xl font-semibold text-slate-900">48</p>
                    </div>
                @endcan
            </div>

            <p class="mt-6 text-xs text-slate-400">{{ __('Last updated: Today') }}</p>
        </section>
    </div>
</div>
