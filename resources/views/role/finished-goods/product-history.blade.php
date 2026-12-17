@extends('layouts.app')

@section('title', 'Daily Output Records')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <a href="{{ route('role.finished-goods.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700">&larr; Back to Finished Goods</a>
    <header>
        <p class="text-sm font-semibold text-violet-700">{{ $product['name'] }} @if($product['variant']) &middot; {{ $product['variant'] }} @endif</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Daily output records</h1>
        <p class="mt-2 text-sm text-slate-600">Daily output history for this product, including each stock update.</p>
    </header>
    <section class="grid gap-4 sm:grid-cols-3">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Current stock</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($product['current_stock']) }} pcs</p></article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Planned quantity</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($product['planned_quantity']) }} pcs</p></article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Assigned plans</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($product['plan_count']) }}</p></article>
    </section>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <header class="border-b border-slate-100 px-5 py-4 sm:px-6"><h2 class="font-semibold text-slate-900">Daily output records</h2><p class="mt-1 text-sm text-slate-500">Open a production plan to view its progress and recorded details.</p></header>
        <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Work date</th><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Production plan</th><th class="px-5 py-3 font-semibold">Output quantity</th><th class="px-5 py-3 font-semibold">Stock status</th><th class="px-5 py-3 text-right font-semibold">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($records as $record)
                    <tr class="hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($record['work_date'])->format('M j, Y') }}</td>
                        <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $record['product_name'] }}</p>@if ($record['variant'])<p class="mt-1 text-xs text-slate-500">{{ $record['variant'] }}</p>@endif</td>
                        <td class="px-5 py-4 font-medium text-slate-700">{{ $record['plan_number'] }}</td>
                        <td class="px-5 py-4 font-semibold tabular-nums text-emerald-700">+{{ number_format($record['quantity']) }} pcs</td>
                        <td class="px-5 py-4">@if ($record['status'] === 'received')<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Added to stock</span>@else<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Upcoming</span>@endif</td>
                        <td class="px-5 py-4 text-right"><a href="{{ route('role.production-plans.show', ['roleSlug' => $roleSlug, 'plan' => $record['production_plan_id']]) }}" class="inline-flex rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">View Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">Daily production output records will appear here.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
</div>
@endsection
