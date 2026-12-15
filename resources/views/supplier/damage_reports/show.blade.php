@extends('layouts.app')

@section('title', 'Damage Report Details')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <a href="{{ route('role.damage-reports.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700 hover:text-violet-900">← Back to Damage Reports</a>
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <header class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <p class="text-sm font-semibold text-violet-700">{{ $report['rfq_number'] }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Business damage report</h1>
            <p class="mt-2 text-sm text-slate-600">Business: <span class="font-semibold text-slate-900">{{ $report['business_name'] }}</span></p>
            <p class="mt-1 text-xs text-slate-500">Requested {{ \Illuminate\Support\Carbon::parse($report['requested_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</p>
            @if ($report['owner_note'])
                <div class="mt-4 rounded-xl border border-violet-100 bg-violet-50 p-4 text-sm text-violet-900"><span class="font-semibold">Business owner note:</span> {{ $report['owner_note'] }}</div>
            @endif
        </header>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold text-slate-900">Reported damaged materials</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @foreach ($report['lines'] as $line)
                    <article class="grid gap-2 py-4 sm:grid-cols-[1fr_auto] sm:items-start">
                        <div>
                            <h3 class="font-semibold text-slate-900">{{ $line['name'] }}</h3>
                            <p class="mt-1 text-sm text-rose-800">Employee report: {{ $line['rejection_reason'] ?: 'No rejection note provided.' }}</p>
                            <p class="mt-1 text-xs text-slate-500">Replacement accepted: {{ number_format($line['accepted_replacement_quantity'], 3) }} {{ $line['unit'] }} · In transit: {{ number_format($line['in_transit_quantity'], 3) }} {{ $line['unit'] }}</p>
                        </div>
                        <div class="text-sm sm:text-right">
                            <p class="font-semibold text-rose-700">{{ number_format($line['rejected_quantity'], 3) }} {{ $line['unit'] }} reported</p>
                            <p class="mt-1 text-slate-600">{{ number_format($line['remaining_quantity'], 3) }} {{ $line['unit'] }} still to replace</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold text-slate-900">Replacement delivery history</h2>
            @forelse ($report['deliveries'] as $delivery)
                <article class="mt-4 rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-semibold text-slate-900">{{ $delivery['reference'] }}</h3>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $delivery['status'] === 'received' ? 'bg-emerald-50 text-emerald-700' : ($delivery['status'] === 'transferred' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">{{ $delivery['status'] === 'ready_to_transfer' ? 'Ready to transfer' : ($delivery['status'] === 'transferred' ? 'Transferred to business' : 'Received by business') }}</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Created {{ \Illuminate\Support\Carbon::parse($delivery['created_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}{{ $delivery['received_at'] ? ' · Received ' . \Illuminate\Support\Carbon::parse($delivery['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '' }}</p>
                    @if ($delivery['supplier_note'])<p class="mt-2 text-sm text-slate-600">{{ $delivery['supplier_note'] }}</p>@endif
                    @if ($delivery['status'] === 'ready_to_transfer')
                        <form method="POST" action="{{ route('role.damage-reports.deliveries.transfer', ['roleSlug' => $roleSlug, 'delivery' => $delivery['id']]) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2 text-xs font-semibold text-white hover:bg-violet-800">Mark transferred</button>
                        </form>
                    @elseif ($delivery['transferred_at'])
                        <p class="mt-2 text-xs text-blue-700">Transferred {{ \Illuminate\Support\Carbon::parse($delivery['transferred_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</p>
                    @endif
                    <div class="mt-3 space-y-1 text-sm text-slate-700">
                        @foreach ($delivery['items'] as $item)
                            <p>{{ $item['name'] }}: sent {{ number_format($item['sent_quantity'], 3) }}, accepted {{ number_format($item['accepted_quantity'], 3) }}, rejected {{ number_format($item['rejected_quantity'], 3) }} {{ $item['unit'] }}</p>
                        @endforeach
                    </div>
                </article>
            @empty
                <p class="mt-2 text-sm text-slate-500">No replacement deliveries have been recorded for this report.</p>
            @endforelse
        </section>

        @if (collect($report['lines'])->sum('remaining_quantity') > 0)
            <form method="POST" action="{{ route('role.damage-reports.deliveries.store', ['roleSlug' => $roleSlug, 'receipt' => $report['id']]) }}" class="space-y-4 rounded-2xl border border-violet-200 bg-white p-5 shadow-sm sm:p-6">
                @csrf
                <div>
                    <h2 class="font-semibold text-slate-900">Create replacement delivery</h2>
                    <p class="mt-1 text-sm text-slate-600">Enter the replacement quantities being shipped now. The business employee will confirm what arrived.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($report['lines'] as $line)
                        <label class="rounded-xl border border-slate-200 p-4 text-sm">
                            <span class="font-semibold text-slate-900">{{ $line['name'] }}</span>
                            <span class="mt-1 block text-xs text-slate-500">{{ number_format($line['remaining_quantity'], 3) }} {{ $line['unit'] }} outstanding</span>
                            <input type="number" name="quantities[{{ $line['id'] }}]" min="0" max="{{ $line['remaining_quantity'] }}" step="0.001" value="{{ old('quantities.' . $line['id'], 0) }}" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" @if ($line['remaining_quantity'] <= 0) disabled @endif>
                        </label>
                    @endforeach
                </div>
                <label class="block text-sm font-medium text-slate-700">Delivery note <span class="font-normal text-slate-400">(optional)</span>
                    <textarea name="supplier_note" maxlength="1000" rows="3" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Add dispatch details or a note for the receiving employee">{{ old('supplier_note') }}</textarea>
                </label>
                <div class="flex justify-end"><button type="submit" class="rounded-lg bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">Create new delivery &amp; shipment</button></div>
            </form>
        @else
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">All reported damaged quantities have replacement deliveries accepted by the business.</div>
        @endif
    </div>
@endsection
