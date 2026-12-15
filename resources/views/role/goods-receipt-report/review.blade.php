@extends('layouts.app')

@section('title', 'Review Damaged Materials')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <a href="{{ route('role.goods-receipt-report.index', ['roleSlug' => $roleSlug]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 hover:text-violet-900">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to Goods Receiving History
        </a>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <header class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <p class="text-sm font-semibold text-violet-700">Business owner review</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Damaged material report</h1>
            <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <p class="text-slate-600">RFQ: <span class="font-semibold text-slate-900">{{ $receipt['rfq_number'] }}</span></p>
                <p class="text-slate-600">Supplier: <span class="font-semibold text-slate-900">{{ $receipt['supplier'] }}</span></p>
                <p class="text-slate-600">Received: <span class="font-semibold text-slate-900">{{ \Illuminate\Support\Carbon::parse($receipt['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</span></p>
                <p class="text-slate-600">Recorded by: <span class="font-semibold text-slate-900">{{ $receipt['receiver'] ?: 'Employee' }}</span></p>
            </div>
        </header>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-slate-900">Receipt and employee report</h2>
                <p class="mt-1 text-sm text-slate-500">Review the rejected quantities and employee notes before requesting a supplier response.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Material</th>
                            <th class="px-5 py-3 font-semibold">Ordered</th>
                            <th class="px-5 py-3 font-semibold">Received</th>
                            <th class="px-5 py-3 font-semibold">Accepted</th>
                            <th class="px-5 py-3 font-semibold">Rejected</th>
                            <th class="px-5 py-3 font-semibold">Employee rejection note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($receipt['items'] as $item)
                            <tr class="align-top {{ $item['rejected_quantity'] > 0 ? 'bg-rose-50/50' : '' }}">
                                <td class="px-5 py-4 font-semibold text-slate-900">
                                    {{ $item['name'] }}
                                    @if ($item['colors'])
                                        <span class="mt-1 block text-xs font-normal text-slate-500">{{ collect($item['colors'])->pluck('name')->join(', ') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format($item['order_quantity'], 3) }} {{ $item['unit'] }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format($item['received_quantity'], 3) }} {{ $item['unit'] }}</td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-emerald-700">{{ number_format($item['accepted_quantity'], 3) }} {{ $item['unit'] }}</td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold {{ $item['rejected_quantity'] > 0 ? 'text-rose-700' : 'text-slate-500' }}">{{ number_format($item['rejected_quantity'], 3) }} {{ $item['unit'] }}</td>
                                <td class="max-w-sm whitespace-normal px-5 py-4 {{ $item['rejected_quantity'] > 0 ? 'text-rose-800' : 'text-slate-400' }}">{{ $item['rejected_quantity'] > 0 ? ($item['rejection_reason'] ?: 'No rejection note provided.') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($receipt['notes'])
                <p class="border-t border-slate-100 px-5 py-3 text-sm text-slate-600 sm:px-6"><span class="font-semibold text-slate-700">Employee receipt note:</span> {{ $receipt['notes'] }}</p>
            @endif
        </section>

        @if ($receipt['damage_reviewed_at'])
            <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 sm:p-6">
                <h2 class="font-semibold text-emerald-900">Request sent to supplier</h2>
                <p class="mt-1 text-sm text-emerald-800">{{ \Illuminate\Support\Carbon::parse($receipt['damage_reviewed_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</p>
                @if ($receipt['damage_review_note'])
                    <p class="mt-2 text-sm text-emerald-900"><span class="font-semibold">Message to supplier:</span> {{ $receipt['damage_review_note'] }}</p>
                @endif
            </section>
        @else
            <section class="rounded-2xl border border-violet-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-semibold text-slate-900">Request a response from the supplier</h2>
                <p class="mt-1 text-sm text-slate-600">Submitting this request shares the damage details and employee notes with the supplier in Shipments &amp; Delivery.</p>
                <form method="POST" action="{{ route('role.goods-receipt-report.review-damage', ['roleSlug' => $roleSlug, 'receipt' => $receipt['id']]) }}" class="mt-4 space-y-3">
                    @csrf
                    <label class="block text-sm font-medium text-slate-700">Message to supplier <span class="font-normal text-slate-400">(optional)</span>
                        <textarea name="review_note" maxlength="1000" rows="3" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100" placeholder="Add context or instructions for the supplier">{{ old('review_note') }}</textarea>
                    </label>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-lg bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">Request to supplier</button>
                    </div>
                </form>
            </section>
        @endif
    </div>
@endsection
