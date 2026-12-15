@extends('layouts.app')

@section('title', 'Low Stock Alerts')

@section('content')
    @php
        $outOfStockCount = $materials->filter(fn ($material) => (float) $material['total_stock'] <= 0)->count();
        $lowStockCount = $materials->count() - $outOfStockCount;
    @endphp
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header>
            <p class="text-sm font-semibold text-violet-700">Employer · Inventory Management</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Low Stock Alerts</h1>
            <p class="mt-1 text-sm text-slate-600">Materials below 50 units or short of what your assigned production plans require. Send a replenishment request to your Business Owner.</p>
        </header>

        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Materials needing attention</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $materials->count() }}</p></article>
            <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm"><p class="text-sm text-amber-800">Low stock</p><p class="mt-2 text-3xl font-bold text-amber-900">{{ $lowStockCount }}</p><p class="mt-1 text-xs text-amber-800">Below 50 or below assigned plan need</p></article>
            <article class="rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm"><p class="text-sm text-rose-800">Out of stock</p><p class="mt-2 text-3xl font-bold text-rose-900">{{ $outOfStockCount }}</p><p class="mt-1 text-xs text-rose-800">No available stock</p></article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-semibold text-slate-900">Low stock and production shortages</h2><p class="mt-1 text-sm text-slate-500">Assigned plan requirements are compared with available stock.</p></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Material</th><th class="px-5 py-3 font-semibold">Current stock</th><th class="px-5 py-3 font-semibold">Threshold</th><th class="px-5 py-3 font-semibold">Assigned plan need</th><th class="px-5 py-3 font-semibold">Plan shortage</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Last received</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($materials as $material)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $material['name'] }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $material['code'] }}</p></td>
                                <td class="px-5 py-4 font-semibold tabular-nums text-slate-900">{{ number_format($material['total_stock'], 3) }} {{ $material['unit'] }}</td>
                                <td class="px-5 py-4 text-slate-600">50 {{ $material['unit'] }}</td>
                                <td class="px-5 py-4 font-medium text-slate-700">{{ $material['plan_required'] > 0 ? number_format($material['plan_required'], 3) . ' ' . $material['unit'] : '—' }}</td>
                                <td class="px-5 py-4 font-semibold {{ $material['plan_shortage'] > 0 ? 'text-rose-700' : 'text-slate-400' }}">{{ $material['plan_shortage'] > 0 ? number_format($material['plan_shortage'], 3) . ' ' . $material['unit'] : '—' }}</td>
                                <td class="px-5 py-4">@if ((float) $material['total_stock'] <= 0)<span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Out of stock</span>@else<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Low stock</span>@endif</td>
                                <td class="px-5 py-4 text-slate-600">{{ $material['last_received_at'] ? \Illuminate\Support\Carbon::parse($material['last_received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y') : 'No receipt yet' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-14 text-center"><p class="font-semibold text-slate-900">No low stock materials</p><p class="mt-1 text-sm text-slate-500">Materials appear here when stock drops below 50 units or an assigned plan needs more than available stock.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
