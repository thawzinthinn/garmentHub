@extends('layouts.app')

@section('title', 'Finished Goods')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header>
            <p class="text-sm font-semibold text-blue-700">Production inventory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Finished Goods</h1>
            <p class="mt-2 text-sm text-slate-600">Review finished stock and daily output records from your assigned production plans.</p>
        </header>

        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-slate-500">Products on your plans</p>
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <x-icon name="clipboard-list" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($summary['product_count']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Distinct assigned products</p>
            </article>
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-emerald-800">Current finished stock</p>
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/70 text-emerald-700">
                        <x-icon name="package-check" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tabular-nums text-emerald-900">{{ number_format($summary['total_stock']) }} <span class="text-base font-semibold">pcs</span></p>
                <p class="mt-1 text-xs text-emerald-800">Output dated today or earlier</p>
            </article>
            <article class="rounded-2xl border border-blue-100 bg-blue-50 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-blue-800">Produced today</p>
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/70 text-blue-700">
                        <x-icon name="activity" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tabular-nums text-blue-900">{{ number_format($summary['today_received']) }} <span class="text-base font-semibold">pcs</span></p>
                <p class="mt-1 text-xs text-blue-800">From today's recorded production output</p>
            </article>
        </section>

        <section x-data="{ openProduct: null }" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-slate-900">Current finished stock</h2>
                <p class="mt-1 text-sm text-slate-500">Stock is calculated from recorded daily output for each assigned product.</p>
            </header>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Assigned plans</th><th class="px-5 py-3 font-semibold">Planned quantity</th><th class="px-5 py-3 font-semibold">Current stock</th><th class="px-5 py-3 font-semibold">Last output</th><th class="px-5 py-3 text-right font-semibold">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            @php
                                $productHistory = collect($history)->where('product_key', $product['key']);
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $product['name'] }}</p>@if ($product['variant'])<p class="mt-1 text-xs text-slate-500">{{ $product['variant'] }}</p>@endif</td>
                                <td class="px-5 py-4 text-slate-600">{{ number_format($product['plan_count']) }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ number_format($product['planned_quantity']) }} pcs</td>
                                <td class="px-5 py-4 font-semibold tabular-nums text-slate-900">{{ number_format($product['current_stock']) }} pcs</td>
                                <td class="px-5 py-4 text-slate-600">{{ $product['latest_received_at'] ? \Illuminate\Support\Carbon::parse($product['latest_received_at'])->format('M j, Y') : 'No output yet' }}</td>
                                <td class="px-5 py-4 text-right"><button type="button" @click="openProduct = openProduct === @js($product['key']) ? null : @js($product['key'])" class="inline-flex rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50" x-text="openProduct === @js($product['key']) ? 'Hide details' : 'View details'"></button></td>
                            </tr>
                            <tr x-show="openProduct === @js($product['key'])" x-cloak class="bg-slate-50/70">
                                <td colspan="6" class="px-5 py-5">
                                    <h3 class="mb-3 text-sm font-semibold text-slate-800">Daily output records</h3>
                                    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                        <table class="w-full min-w-[700px] text-left text-xs">
                                            <thead class="bg-slate-50 uppercase tracking-wide text-slate-500">
                                                <tr>
                                                    <th class="px-4 py-3 font-semibold">Work date</th>
                                                    <th class="px-4 py-3 font-semibold">Production plan</th>
                                                    <th class="px-4 py-3 font-semibold">Output quantity</th>
                                                    <th class="px-4 py-3 font-semibold">Plan progress</th>
                                                    <th class="px-4 py-3 font-semibold">Stock update</th>
                                                    <th class="px-4 py-3 font-semibold">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                @forelse ($productHistory as $record)
                                                    <tr>
                                                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ \Illuminate\Support\Carbon::parse($record['work_date'])->format('M j, Y') }}</td>
                                                        <td class="px-4 py-3 font-medium text-slate-700">{{ $record['plan_number'] }}</td>
                                                        <td class="whitespace-nowrap px-4 py-3 font-semibold text-emerald-700">+{{ number_format($record['quantity']) }} pcs</td>
                                                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ number_format($record['plan_percent'], 1) }}% of {{ number_format($record['plan_quantity']) }} pcs</td>
                                                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                                            @if ($record['status'] === 'received')
                                                                {{ number_format($record['previous_stock']) }} &rarr; {{ number_format($record['new_stock']) }} pcs
                                                            @else
                                                                Not added yet
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            @if ($record['status'] === 'received')
                                                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 font-semibold text-emerald-700">Added to stock</span>
                                                            @else
                                                                <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">Upcoming</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No daily output records for this product yet.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">Products from your assigned production plans will appear here.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
@endsection

