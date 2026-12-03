@extends('layouts.app')

@section('title', __('Business Dashboard'))
@section('description', __('An overview of your garment business: production, inventory, sales and procurement.'))

{{--
    Business owner dashboard.
    Pass these from your controller; sample values below are used only when a variable is missing:
    $kpis, $salesByMonth, $productionOrders, $lowStock, $rfqs, $expenseBreakdown
--}}

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? __('morning') : ($hour < 18 ? __('afternoon') : __('evening'));
    $currency = $currency ?? 'MMK';

    $kpis = $kpis ?? [
        ['label' => __('Sales this month'),     'value' => 18450000, 'money' => true,  'change' => 12.4],
        ['label' => __('Expenses this month'),  'value' => 9320000,  'money' => true,  'change' => -3.1],
        ['label' => __('Active production'),    'value' => 7,        'money' => false, 'change' => 2],
        ['label' => __('Open RFQs'),            'value' => 4,        'money' => false, 'change' => 1],
    ];

    $salesByMonth = $salesByMonth ?? [
        'Jan' => 9.2, 'Feb' => 11.0, 'Mar' => 10.4, 'Apr' => 13.1, 'May' => 12.6, 'Jun' => 15.8,
        'Jul' => 14.2, 'Aug' => 16.9, 'Sep' => 15.1, 'Oct' => 17.4, 'Nov' => 16.2, 'Dec' => 18.5,
    ];
    $maxSales = max($salesByMonth) ?: 1;

    $productionOrders = $productionOrders ?? [
        ['code' => 'PO-1042', 'product' => __('Cotton shirts'),  'qty' => 1200, 'progress' => 75, 'due' => now()->addDays(4)],
        ['code' => 'PO-1043', 'product' => __('Denim jeans'),    'qty' => 800,  'progress' => 40, 'due' => now()->addDays(9)],
        ['code' => 'PO-1044', 'product' => __('School uniforms'),'qty' => 2500, 'progress' => 15, 'due' => now()->addDays(16)],
        ['code' => 'PO-1039', 'product' => __('Polo shirts'),    'qty' => 600,  'progress' => 95, 'due' => now()->addDay()],
    ];

    $lowStock = $lowStock ?? [
        ['name' => __('White cotton fabric'), 'qty' => 45,  'unit' => 'm',     'min' => 200],
        ['name' => __('Metal zippers 18cm'),  'qty' => 120, 'unit' => 'pcs',   'min' => 500],
        ['name' => __('Navy sewing thread'),  'qty' => 8,   'unit' => 'cones', 'min' => 30],
    ];

    $rfqs = $rfqs ?? [
        ['material' => __('Denim fabric 12oz'), 'supplier_count' => 3, 'status' => 'quoted'],
        ['material' => __('Plastic buttons'),   'supplier_count' => 2, 'status' => 'pending'],
        ['material' => __('Woven labels'),      'supplier_count' => 1, 'status' => 'accepted'],
    ];

    $expenseBreakdown = $expenseBreakdown ?? [
        ['label' => __('Raw materials'), 'percent' => 48, 'color' => 'bg-violet-700'],
        ['label' => __('Wages'),         'percent' => 32, 'color' => 'bg-violet-400'],
        ['label' => __('Utilities'),     'percent' => 12, 'color' => 'bg-fuchsia-400'],
        ['label' => __('Other'),         'percent' => 8,  'color' => 'bg-violet-200'],
    ];

    $rfqStatus = [
        'pending'  => ['bg-amber-50 text-amber-700 ring-amber-100', __('Awaiting quotes')],
        'quoted'   => ['bg-violet-50 text-violet-700 ring-violet-100', __('Quotes received')],
        'accepted' => ['bg-emerald-50 text-emerald-700 ring-emerald-100', __('Accepted')],
    ];

    $money = fn ($v) => number_format($v) . ' ' . $currency;
@endphp

<div class="space-y-6">

    {{-- ===================== WELCOME BANNER ===================== --}}
    <div class="relative isolate overflow-hidden rounded-2xl bg-violet-950 px-6 py-8 text-white sm:px-8">
        <div class="absolute -right-16 -top-16 -z-10 h-64 w-64 rounded-full bg-violet-600/40 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 -z-10 h-56 w-56 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">
                    {{ __('Good') }} {{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="mt-2 text-sm text-violet-100/70">{{ __('Here is how your garment business is doing today.') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ url('/production/create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-violet-900 shadow-lg shadow-violet-950/40 transition hover:-translate-y-0.5">
                    + {{ __('New production order') }}
                </a>
                <a href="{{ url('/sales/create') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                    {{ __('Record a sale') }}
                </a>
                <a href="{{ url('/suppliers') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">
                    {{ __('Find suppliers') }}
                </a>
            </div>
        </div>
    </div>

    {{-- ===================== KPI CARDS ===================== --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            @php $up = $kpi['change'] >= 0; @endphp
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $kpi['label'] }}</p>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">
                    {{ $kpi['money'] ? $money($kpi['value']) : number_format($kpi['value']) }}
                </p>
                <p class="mt-3 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $up ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ $up ? '↑' : '↓' }}
                    {{ $kpi['money'] ? abs($kpi['change']) . '%' : abs($kpi['change']) }}
                    <span class="text-slate-500">{{ __('vs last month') }}</span>
                </p>
            </article>
        @endforeach
    </div>

    {{-- ===================== SALES CHART + EXPENSES ===================== --}}
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(18rem,0.8fr)]">

        <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="sales-heading">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-violet-600"></span>
                    <div>
                        <h2 id="sales-heading" class="text-sm font-semibold text-slate-900">{{ __('Sales overview') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('Monthly sales, in millions') }} ({{ $currency }})</p>
                    </div>
                </div>
                <a href="{{ url('/reports/sales') }}" class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100">{{ __('Full report') }} →</a>
            </div>

            <div class="mt-8 flex h-56 items-end gap-2 sm:gap-3">
                @foreach ($salesByMonth as $month => $value)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[10px] font-medium text-violet-700 opacity-0 transition group-hover:opacity-100">{{ $value }}M</span>
                        <div class="w-full rounded-t-md bg-gradient-to-t from-violet-700 to-fuchsia-400 transition group-hover:from-violet-800"
                            style="height: {{ round($value / $maxSales * 100) }}%"></div>
                        <span class="text-[11px] text-slate-500">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="expenses-heading">
            <div class="flex items-center gap-3">
                <span class="h-8 w-1 rounded-full bg-fuchsia-500"></span>
                <div>
                    <h2 id="expenses-heading" class="text-sm font-semibold text-slate-900">{{ __('Where money goes') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ __('Expense breakdown this month') }}</p>
                </div>
            </div>

            <div class="mt-6 flex h-3 overflow-hidden rounded-full">
                @foreach ($expenseBreakdown as $e)
                    <div class="{{ $e['color'] }}" style="width: {{ $e['percent'] }}%"></div>
                @endforeach
            </div>

            <ul class="mt-6 space-y-3">
                @foreach ($expenseBreakdown as $e)
                    <li class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-slate-700"><span class="h-2.5 w-2.5 rounded-full {{ $e['color'] }}"></span>{{ $e['label'] }}</span>
                        <span class="font-semibold text-slate-900">{{ $e['percent'] }}%</span>
                    </li>
                @endforeach
            </ul>

            <a href="{{ url('/expenses') }}" class="mt-6 block rounded-xl border border-violet-100 py-2.5 text-center text-sm font-semibold text-violet-700 hover:bg-violet-50">{{ __('Manage expenses') }}</a>
        </section>
    </div>

    {{-- ===================== PRODUCTION ORDERS ===================== --}}
    <section class="overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm" aria-labelledby="production-heading">
        <div class="flex items-center justify-between gap-4 border-b border-violet-100 px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="h-8 w-1 rounded-full bg-violet-600"></span>
                <div>
                    <h2 id="production-heading" class="text-sm font-semibold text-slate-900">{{ __('Production in progress') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ __('Orders currently on the factory floor') }}</p>
                </div>
            </div>
            <a href="{{ url('/production') }}" class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100">{{ __('All orders') }} →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left">
                <thead class="bg-violet-50/60">
                    <tr class="text-xs uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3 font-semibold sm:px-6">{{ __('Order') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('Quantity') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('Progress') }}</th>
                        <th class="px-5 py-3 text-right font-semibold sm:px-6">{{ __('Due') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-violet-50">
                    @foreach ($productionOrders as $order)
                        @php $soon = \Illuminate\Support\Carbon::parse($order['due'])->diffInDays(now(), true) <= 2; @endphp
                        <tr class="hover:bg-violet-50/40">
                            <td class="px-5 py-3.5 sm:px-6">
                                <p class="text-sm font-medium text-slate-900">{{ $order['product'] }}</p>
                                <p class="text-xs text-slate-500">{{ $order['code'] }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-slate-700">{{ number_format($order['qty']) }} {{ __('pcs') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-1.5 w-32 rounded-full bg-violet-100">
                                        <div class="h-1.5 rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-400" style="width: {{ $order['progress'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700">{{ $order['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right sm:px-6">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $soon ? 'bg-rose-50 text-rose-700' : 'text-slate-500' }}">
                                    {{ \Illuminate\Support\Carbon::parse($order['due'])->format('M j') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===================== LOW STOCK + RFQS ===================== --}}
    <div class="grid gap-6 lg:grid-cols-2">

        <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="stock-heading">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-rose-500"></span>
                    <div>
                        <h2 id="stock-heading" class="text-sm font-semibold text-slate-900">{{ __('Low stock materials') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('Below your minimum level') }}</p>
                    </div>
                </div>
                <a href="{{ url('/inventory') }}" class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100">{{ __('Inventory') }} →</a>
            </div>

            <ul class="mt-5 space-y-4">
                @forelse ($lowStock as $item)
                    @php $pct = min(100, round($item['qty'] / max($item['min'], 1) * 100)); @endphp
                    <li>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-800">{{ $item['name'] }}</span>
                            <span class="text-slate-500"><span class="font-semibold text-rose-600">{{ number_format($item['qty']) }}</span> / {{ number_format($item['min']) }} {{ $item['unit'] }}</span>
                        </div>
                        <div class="mt-2 h-1.5 rounded-full bg-rose-50"><div class="h-1.5 rounded-full bg-rose-400" style="width: {{ $pct }}%"></div></div>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-500">{{ __('All materials are well stocked.') }}</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="rfq-heading">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-fuchsia-500"></span>
                    <div>
                        <h2 id="rfq-heading" class="text-sm font-semibold text-slate-900">{{ __('Requests for quotation') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('Your latest supplier requests') }}</p>
                    </div>
                </div>
                <a href="{{ url('/rfqs/create') }}" class="rounded-full bg-violet-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-800">+ {{ __('New RFQ') }}</a>
            </div>

            <ul class="mt-5 divide-y divide-violet-50">
                @forelse ($rfqs as $rfq)
                    @php [$cls, $label] = $rfqStatus[$rfq['status']] ?? $rfqStatus['pending']; @endphp
                    <li class="flex items-center justify-between gap-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-sm text-violet-700">▤</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $rfq['material'] }}</p>
                                <p class="text-xs text-slate-500">{{ trans_choice(':count supplier|:count suppliers', $rfq['supplier_count']) }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $cls }}">{{ $label }}</span>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-500">{{ __('No requests yet.') }}</li>
                @endforelse
            </ul>
        </section>
    </div>

</div>
@endsection