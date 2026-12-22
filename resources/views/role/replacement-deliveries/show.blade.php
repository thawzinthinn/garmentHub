@extends('layouts.app')

@section('title', 'Replacement Delivery Receiving')

@section('content')
    <div class="space-y-6">
        <a href="{{ route('role.replacement-deliveries.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Replacement Deliveries</a>
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <main class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-200 bg-slate-50/70 p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-blue-700">Replacement goods receiving</p>
                        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $delivery['reference'] }}</h1>
                        <p class="mt-1 text-sm text-slate-600">RFQ {{ $delivery['rfq_number'] }} · Supplier: {{ $delivery['supplier'] }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $delivery['status'] === 'received' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $delivery['status'] === 'received' ? 'Receipt recorded' : 'Awaiting receiving' }}</span>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-white p-3"><p class="text-xs font-semibold uppercase text-slate-400">Transferred</p><p class="mt-1 text-sm font-medium text-slate-800">{{ $delivery['transferred_at'] ? \Illuminate\Support\Carbon::parse($delivery['transferred_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '—' }}</p></div>
                    <div class="rounded-xl border border-slate-200 bg-white p-3"><p class="text-xs font-semibold uppercase text-slate-400">Supplier note</p><p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $delivery['supplier_note'] ?: 'No supplier note provided.' }}</p></div>
                </div>
            </header>

            @if ($delivery['status'] === 'transferred')
                <form method="POST" action="{{ route('role.replacement-deliveries.receive', ['roleSlug' => $roleSlug, 'delivery' => $delivery['id']]) }}" class="space-y-5 p-5 sm:p-7">
                    @csrf
                    <div><h2 class="text-lg font-bold text-slate-900">Record materials received</h2><p class="mt-1 text-sm text-slate-600">Enter the physical quantity received. All received units, including rejected units, are added to employee stock; rejected units are tracked separately.</p></div>
                    @foreach ($delivery['items'] as $item)
                        <section x-data="{ received: @js((float) old('received_quantity.' . $item['id'], $item['sent_quantity'])), rejected: @js((float) old('rejected_quantity.' . $item['id'], 0)) }" class="rounded-xl border border-slate-200 p-4 sm:p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div><h3 class="font-semibold text-slate-900">{{ $item['name'] }}</h3><p class="mt-1 text-sm text-slate-500">Supplier sent {{ number_format($item['sent_quantity'], 3) }} {{ $item['unit'] }}</p></div>
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800">Material detail</span>
                            </div>
                            @if ($delivery['status'] === 'received')
                                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                                    <p class="rounded-lg bg-slate-50 p-3 text-sm">Received <strong>{{ number_format($item['received_quantity'], 3) }} {{ $item['unit'] }}</strong></p>
                                    <p class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">Accepted <strong>{{ number_format($item['accepted_quantity'], 3) }} {{ $item['unit'] }}</strong></p>
                                    <p class="rounded-lg bg-rose-50 p-3 text-sm text-rose-800">Rejected <strong>{{ number_format($item['rejected_quantity'], 3) }} {{ $item['unit'] }}</strong></p>
                                </div>
                                @if ($item['rejection_reason'])<p class="mt-3 text-sm text-rose-700">Reason: {{ $item['rejection_reason'] }}</p>@endif
                            @else
                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <label class="text-xs font-semibold text-slate-600">Received quantity ({{ $item['unit'] }})<input type="number" name="received_quantity[{{ $item['id'] }}]" min="0" max="{{ $item['sent_quantity'] }}" step="0.001" x-model.number="received" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900"></label>
                                    <label class="text-xs font-semibold text-slate-600">Rejected quantity ({{ $item['unit'] }})<input type="number" name="rejected_quantity[{{ $item['id'] }}]" min="0" max="{{ $item['sent_quantity'] }}" step="0.001" x-bind:max="received" x-model.number="rejected" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900"></label>
                                </div>
                                <p class="mt-3 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800">Will add to stock: <strong x-text="`${Math.max(0, Number(received || 0)).toFixed(3)} {{ $item['unit'] }}`"></strong></p>
                                <label class="mt-3 block text-xs font-semibold text-slate-600">Rejection note (required when rejecting)<input type="text" name="rejection_reason[{{ $item['id'] }}]" maxlength="500" value="{{ old('rejection_reason.' . $item['id']) }}" placeholder="Describe damaged or missing material" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900"></label>
                            @endif
                        </section>
                    @endforeach
                    @if ($delivery['status'] === 'transferred')
                        <div class="flex justify-end"><button type="submit" class="rounded-lg bg-blue-700 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-800">Save receiving record</button></div>
                    @endif
                </form>
            @else
                <div class="p-5 sm:p-7"><h2 class="text-lg font-bold text-slate-900">Receiving record saved</h2><p class="mt-1 text-sm text-slate-600">All physically received quantities were added to employee raw material stock. Rejected quantities remain tracked separately in stock history.</p></div>
            @endif
        </main>
    </div>
@endsection
