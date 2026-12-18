@extends('layouts.app')

@section('title', 'Finished Goods')

@section('content')
    @php
        $finishedGoods = collect($finishedGoods ?? []);
        $acceptedQuantity = $finishedGoods->where('status', 'accepted')->sum('quantity');
        $pendingTransfers = $finishedGoods->where('status', 'pending')->count();
        $totalQuantity = $finishedGoods->sum('quantity');
    @endphp
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header>
            <p class="text-sm font-semibold text-blue-700">Business Overview / Inventory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Finished Goods</h1>
            <p class="mt-2 text-sm text-slate-600">Review completed production transferred by your employees and accept or reject each plan.</p>
        </header>

        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5 shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-emerald-800">Accepted units</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-emerald-950">{{ number_format($acceptedQuantity) }} <span class="text-sm font-medium">pieces</span></p>
                    </div>
                    <span class="rounded-xl bg-white/80 p-2.5 text-emerald-700">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-emerald-800">Accepted into your finished goods inventory.</p>
            </article>
            <article class="rounded-2xl border border-amber-100 bg-amber-50/70 p-5 shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-amber-800">Pending transfers</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-amber-950">{{ number_format($pendingTransfers) }} <span class="text-sm font-medium">transfers</span></p>
                    </div>
                    <span class="rounded-xl bg-white/80 p-2.5 text-amber-700">
                        <x-icon name="clock-3" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-amber-800">Awaiting your review.</p>
            </article>
            <article class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5 shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-blue-800">Total units</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-blue-950">{{ number_format($totalQuantity) }} <span class="text-sm font-medium">pieces</span></p>
                    </div>
                    <span class="rounded-xl bg-white/80 p-2.5 text-blue-700">
                        <x-icon name="layers" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-blue-800">Across all finished goods transfers.</p>
            </article>
        </section>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
        @endif
        @error('decision')
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800">{{ $message }}</div>
        @enderror

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="font-bold text-slate-900">Finished goods transfers</h2>
                <p class="mt-1 text-sm text-slate-500">Accept or reject pending transfers. Each completed plan is listed once.</p>
            </header>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3 font-semibold">Date</th><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Variant</th><th class="px-5 py-3 font-semibold">Production plan</th><th class="px-5 py-3 font-semibold">Employee</th><th class="px-5 py-3 text-right font-semibold">Quantity</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 text-right font-semibold">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($finishedGoods ?? [] as $item)
                            @php($statusClass = match ($item['status']) { 'accepted' => 'bg-emerald-50 text-emerald-700', 'rejected' => 'bg-rose-50 text-rose-700', default => 'bg-amber-50 text-amber-700' })
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($item['work_date'])->format('M j, Y') }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-900">{{ $item['product'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $item['variant'] ?: '—' }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $item['plan_number'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $item['employee'] ?: '—' }}</td>
                                <td class="px-5 py-4 text-right font-semibold tabular-nums text-slate-900">{{ number_format($item['quantity']) }}</td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($item['status']) }}</span></td>
                                <td class="px-5 py-4 text-right">
                                    @if ($item['status'] === 'pending')
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('role.finished-goods.respond', ['roleSlug' => $roleSlug, 'plan' => $item['id'], 'decision' => 'accept']) }}">@csrf<button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800">Accept</button></form>
                                            <form method="POST" action="{{ route('role.finished-goods.respond', ['roleSlug' => $roleSlug, 'plan' => $item['id'], 'decision' => 'reject']) }}">@csrf<button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Reject</button></form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Reviewed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-5 py-14 text-center"><p class="font-semibold text-slate-900">No finished goods transfers</p><p class="mt-1 text-sm text-slate-500">Employee transfers from completed production plans will appear here.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
