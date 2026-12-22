@extends('layouts.app')

@php
    $isBusinessOwnerRole = \Illuminate\Support\Str::beforeLast(
        (string) request()->route('roleSlug'),
        '--'
    ) === 'business-owner';
@endphp

@section('title', 'Goods Receiving History')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif
        <header>
            <p class="text-sm font-semibold text-blue-700">Inventory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Goods Receiving History</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Review regular and replacement supplier deliveries received by your employer team, including accepted and rejected quantities and stock balances.</p>
        </header>

        <section @class([
            'grid gap-4 sm:grid-cols-2',
            'xl:grid-cols-3' => $isBusinessOwnerRole,
            'xl:grid-cols-4' => !$isBusinessOwnerRole,
        ])>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Recorded receipts</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($summary['receipt_count']) }}</p>
                    </div>
                    <span class="rounded-xl bg-blue-50 p-2 text-blue-700"><x-icon name="clipboard-check" class="h-5 w-5" /></span>
                </div>
                <p class="mt-1 text-xs text-slate-500">Supplier deliveries inspected</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Material lines</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($summary['line_count']) }}</p>
                    </div>
                    <span class="rounded-xl bg-indigo-50 p-2 text-indigo-700"><x-icon name="layers" class="h-5 w-5" /></span>
                </div>
                <p class="mt-1 text-xs text-slate-500">Individual items checked on receipt</p>
            </article>
            <article class="rounded-2xl border border-rose-100 bg-rose-50 p-4 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-rose-800">Lines with rejected quantity</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-rose-900">{{ number_format($summary['rejected_line_count']) }}</p>
                    </div>
                    <span class="rounded-xl bg-white/80 p-2 text-rose-700"><x-icon name="alert-triangle" class="h-5 w-5" /></span>
                </div>
                <p class="mt-1 text-xs text-rose-800">Review the rejection reason on each line</p>
            </article>
            @unless ($isBusinessOwnerRole)
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Quantity totals by unit</h2>
                        </div>
                        <span class="rounded-xl bg-emerald-50 p-2 text-emerald-700"><x-icon name="activity" class="h-5 w-5" /></span>
                    </div>
                    <div class="mt-2 space-y-2">
                        @forelse ($totalsByUnit as $total)
                            <div class="border-t border-slate-100 pt-2 first:border-0 first:pt-0">
                                <p class="text-xs font-semibold text-slate-800">{{ $total['unit'] }}</p>
                                <div class="mt-1 grid grid-cols-2 gap-3">
                                    <div><p class="text-xs text-slate-500">Accepted</p><p class="mt-0.5 text-sm font-bold tabular-nums text-emerald-700">{{ number_format($total['accepted_quantity'], 3) }}</p></div>
                                    <div><p class="text-xs text-slate-500">Rejected</p><p class="mt-0.5 text-sm font-bold tabular-nums text-rose-700">{{ number_format($total['rejected_quantity'], 3) }}</p></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No quantity totals yet.</p>
                        @endforelse
                    </div>
                </article>
            @endunless
        </section>

        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Receipt details</h2>
                <p class="mt-1 text-sm text-slate-500">Each page shows up to two receipts, including who recorded them and the quantity decision for every material line.</p>
            </div>

            @forelse ($receiptPages as $receipt)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <header class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-slate-900">{{ $receipt['rfq_number'] }}</h3>
                                @if (!empty($receipt['is_replacement']))
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Replacement {{ $receipt['reference'] }}</span>
                                @endif
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $receipt['decision'] === 'accepted' ? 'bg-emerald-50 text-emerald-700' : ($receipt['decision'] === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">
                                    {{ \Illuminate\Support\Str::headline($receipt['decision']) }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">Supplier: <span class="font-medium text-slate-800">{{ $receipt['supplier'] }}</span></p>
                            <p class="mt-1 text-xs text-slate-500">
                                Received {{ \Illuminate\Support\Carbon::parse($receipt['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}
                                · Recorded by {{ $receipt['receiver'] ?: 'Employer' }}
                            </p>
                        </div>
                    </header>

                    @if ($receipt['supplier_response'])
                        <div class="border-b border-blue-100 bg-blue-50 px-5 py-3 sm:px-6">
                            <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Supplier delivery response</p>
                            <p class="mt-1 text-sm font-semibold text-blue-900">{{ match ($receipt['supplier_response']) {
                                'confirm_remaining_delivery' => 'Confirmed remaining delivery',
                                'partial_delivery' => 'Partial delivery',
                                'unable_to_deliver_now' => 'Unable to deliver now',
                                default => \Illuminate\Support\Str::headline($receipt['supplier_response']),
                            } }}</p>
                            @if ($receipt['supplier_expected_remaining_date'])
                                <p class="mt-1 text-sm text-blue-800">Expected remaining delivery: {{ \Illuminate\Support\Carbon::parse($receipt['supplier_expected_remaining_date'])->format('M j, Y') }}</p>
                            @endif
                            @if ($receipt['supplier_response_note'])
                                <p class="mt-1 text-sm text-blue-800">{{ $receipt['supplier_response_note'] }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1100px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Material</th>
                                    <th class="px-5 py-3 font-semibold">Ordered</th>
                                    <th class="px-5 py-3 font-semibold">Received</th>
                                    <th class="px-5 py-3 font-semibold">Rejected</th>
                                    <th class="px-5 py-3 font-semibold">Rejection reason</th>
                                    <th class="px-5 py-3 font-semibold">New stock balance</th>
                                    <th class="px-5 py-3 font-semibold">Review</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($receipt['items'] as $item)
                                    <tr class="align-top hover:bg-slate-50/70">
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-slate-900">{{ $item['name'] }}</p>
                                            @if ($item['colors'])
                                                <div class="mt-1 flex flex-wrap gap-1">
                                                    @foreach ($item['colors'] as $color)
                                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ $color['name'] }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format($item['order_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format($item['received_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 font-semibold {{ $item['rejected_quantity'] > 0 ? 'text-rose-700' : 'text-slate-500' }}">{{ !$receipt['damage_reviewed_at'] && $item['rejected_quantity'] > 0 ? 'Open Review' : number_format($item['rejected_quantity'], 3) . ' ' . $item['unit'] }}</td>
                                        <td class="max-w-xs px-5 py-4">
                                            @if ($item['rejected_quantity'] > 0)
                                                <p class="whitespace-normal text-rose-800">{{ !$receipt['damage_reviewed_at'] ? 'Open Review to view employee note.' : ($item['rejection_reason'] ?: 'No reason was recorded.') }}</p>
                                            @else
                                                <span class="text-slate-400">&mdash;</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                            {{ $item['new_stock'] === null ? '—' : number_format($item['new_stock'], 3) . ' ' . $item['unit'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($item['rejected_quantity'] > 0 && empty($receipt['is_replacement']))
                                                <a href="{{ route('role.goods-receipt-report.review', ['roleSlug' => $roleSlug, 'receipt' => $receipt['id']]) }}" class="inline-flex rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                                    {{ $receipt['damage_reviewed_at'] ? 'View review' : 'Review' }}
                                                </a>
                                            @elseif (!empty($receipt['is_replacement']))
                                                <span class="text-xs font-medium text-blue-700">Replacement receipt</span>
                                            @else
                                                <span class="text-slate-400">&mdash;</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($receipt['notes'])
                        <p class="border-t border-slate-100 px-5 py-3 text-sm text-slate-600 sm:px-6"><span class="font-semibold text-slate-700">Receipt notes:</span> {{ $receipt['notes'] }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="clipboard-list" class="h-6 w-6" /></span>
                    <h3 class="mt-4 font-semibold text-slate-900">No goods receipts recorded</h3>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">When an employer records a supplier delivery, its accepted and rejected quantities will appear in this report.</p>
                </div>
            @endforelse
            @if ($receiptPages->hasPages())
                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-500">
                        Showing {{ $receiptPages->firstItem() }}–{{ $receiptPages->lastItem() }} of {{ $receiptPages->total() }} receipts
                    </p>
                    <nav role="navigation" aria-label="Pagination">
                        <div class="flex items-center gap-1.5">
                            @if ($receiptPages->onFirstPage())
                                <span aria-disabled="true" aria-label="Previous page" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl bg-blue-300 text-white">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </span>
                            @else
                                <a href="{{ $receiptPages->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-400 text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </a>
                            @endif

                            <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-700 text-sm font-semibold text-white">
                                {{ $receiptPages->currentPage() }}
                            </span>

                            @if ($receiptPages->hasMorePages())
                                <a href="{{ $receiptPages->nextPageUrl() }}" rel="next" aria-label="Next page" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-400 text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </a>
                            @else
                                <span aria-disabled="true" aria-label="Next page" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl bg-blue-300 text-white">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </span>
                            @endif
                        </div>
                    </nav>
                </div>
            @endif
        </section>
    </div>
@endsection
