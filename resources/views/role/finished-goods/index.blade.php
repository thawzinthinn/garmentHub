@extends('layouts.app')

@section('title', 'Finished Goods')

@section('content')
    <div x-data="{ tab: 'stock' }" class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header>
            <p class="text-sm font-semibold text-violet-700">Production inventory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Finished Goods</h1>
            <p class="mt-2 text-sm text-slate-600">Completed output from your assigned production plans is recorded here automatically.</p>
        </header>

        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Products on your plans</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($summary['product_count']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Distinct assigned products</p>
            </article>
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm">
                <p class="text-sm font-medium text-emerald-800">Current finished stock</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-emerald-900">{{ number_format($summary['total_stock']) }} <span class="text-base font-semibold">pcs</span></p>
                <p class="mt-1 text-xs text-emerald-800">Daily output dated today or earlier</p>
            </article>
            <article class="rounded-2xl border border-violet-100 bg-violet-50 p-5 shadow-sm">
                <p class="text-sm font-medium text-violet-800">Received today</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-violet-900">{{ number_format($summary['today_received']) }} <span class="text-base font-semibold">pcs</span></p>
                <p class="mt-1 text-xs text-violet-800">From today's recorded production output</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-4 sm:px-6">
                <nav class="-mb-px flex gap-6 overflow-x-auto" aria-label="Finished goods sections">
                    <button type="button" @click="tab = 'stock'" :aria-current="tab === 'stock' ? 'page' : null"
                        :class="tab === 'stock' ? 'border-violet-600 text-violet-700' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700'"
                        class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-semibold transition">
                        Current Stock
                    </button>
                    <button type="button" @click="tab = 'receiving'" :aria-current="tab === 'receiving' ? 'page' : null"
                        :class="tab === 'receiving' ? 'border-violet-600 text-violet-700' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700'"
                        class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-semibold transition">
                        Finished Goods Receiving
                        <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ count($receipts) }}</span>
                    </button>
                    <button type="button" @click="tab = 'history'" :aria-current="tab === 'history' ? 'page' : null"
                        :class="tab === 'history' ? 'border-violet-600 text-violet-700' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700'"
                        class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-semibold transition">
                        Stock History
                    </button>
                </nav>
            </div>

            <div x-show="tab === 'stock'" x-cloak>
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="font-semibold text-slate-900">Current finished stock</h2>
                    <p class="mt-1 text-sm text-slate-500">Stock is calculated from recorded daily output for each assigned product.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Assigned plans</th><th class="px-5 py-3 font-semibold">Planned quantity</th><th class="px-5 py-3 font-semibold">Current stock</th><th class="px-5 py-3 font-semibold">Last received</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($products as $product)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $product['name'] }}</p>@if ($product['variant'])<p class="mt-1 text-xs text-slate-500">{{ $product['variant'] }}</p>@endif</td>
                                    <td class="px-5 py-4 text-slate-600">{{ number_format($product['plan_count']) }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ number_format($product['planned_quantity']) }} pcs</td>
                                    <td class="px-5 py-4 font-semibold tabular-nums text-slate-900">{{ number_format($product['current_stock']) }} pcs</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $product['latest_received_at'] ? \Illuminate\Support\Carbon::parse($product['latest_received_at'])->format('M j, Y') : 'No output yet' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-14 text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="package" class="h-6 w-6" /></span>
                                    <p class="mt-3 font-semibold text-slate-900">No assigned products yet</p>
                                    <p class="mt-1 text-sm text-slate-500">Products from production plans assigned to you will appear here.</p>
                                </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="tab === 'receiving'" x-cloak>
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="font-semibold text-slate-900">Finished goods receiving</h2>
                    <p class="mt-1 text-sm text-slate-500">Each daily output record adds finished pieces to stock on its work date.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 font-semibold">Work date</th><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Production plan</th><th class="px-5 py-3 font-semibold">Received quantity</th><th class="px-5 py-3 font-semibold">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($receipts as $receipt)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($receipt['work_date'])->format('M j, Y') }}</td>
                                    <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $receipt['product_name'] }}</p>@if ($receipt['variant'])<p class="mt-1 text-xs text-slate-500">{{ $receipt['variant'] }}</p>@endif</td>
                                    <td class="px-5 py-4 font-medium text-slate-700">{{ $receipt['plan_number'] }}</td>
                                    <td class="px-5 py-4 font-semibold tabular-nums text-emerald-700">+{{ number_format($receipt['quantity']) }} pcs</td>
                                    <td class="px-5 py-4">
                                        @if ($receipt['status'] === 'received')
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Added to stock</span>
                                        @else
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Upcoming</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-slate-500">Daily production output records will appear here.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="tab === 'history'" x-cloak>
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="font-semibold text-slate-900">Finished stock movements</h2>
                    <p class="mt-1 text-sm text-slate-500">Production receipts show the quantity added and the resulting product balance.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 font-semibold">Date</th><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Reference</th><th class="px-5 py-3 font-semibold">Movement</th><th class="px-5 py-3 font-semibold">Balance after movement</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($history as $movement)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($movement['work_date'])->format('M j, Y') }}</td>
                                    <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $movement['product_name'] }}</p>@if ($movement['variant'])<p class="mt-1 text-xs text-slate-500">{{ $movement['variant'] }}</p>@endif</td>
                                    <td class="px-5 py-4 font-medium text-slate-700">{{ $movement['plan_number'] }}</td>
                                    <td class="px-5 py-4 font-semibold tabular-nums text-emerald-700">+{{ number_format($movement['quantity']) }} pcs</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                        @if ($movement['status'] === 'received')
                                            {{ number_format($movement['previous_stock']) }} <span class="mx-1 text-slate-400" aria-hidden="true">→</span> <span class="font-semibold text-slate-900">{{ number_format($movement['new_stock']) }} pcs</span>
                                        @else
                                            <span class="text-amber-700">Not in stock yet</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-slate-500">No stock movements recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
