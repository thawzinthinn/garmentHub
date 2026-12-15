@extends('layouts.app')

@section('title', 'Replacement Deliveries')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header>
            <p class="text-sm font-semibold text-violet-700">Inventory Management</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Replacement Deliveries</h1>
            <p class="mt-1 text-sm text-slate-600">Review replacement shipments and record what arrived.</p>
        </header>
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        @forelse ($deliveries as $delivery)
            <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">{{ $delivery['reference'] }} · {{ $delivery['rfq_number'] }}</p>
                    <h2 class="mt-1 font-bold text-slate-900">Supplier: {{ $delivery['supplier'] }}</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ count($delivery['items']) }} material lines · {{ $delivery['status'] === 'received' ? 'Receipt recorded' : 'Awaiting receiving' }}</p>
                    <p class="mt-1 text-xs text-slate-500">Transferred {{ $delivery['transferred_at'] ? \Illuminate\Support\Carbon::parse($delivery['transferred_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '—' }}</p>
                </div>
                <a href="{{ route('role.replacement-deliveries.show', ['roleSlug' => $roleSlug, 'delivery' => $delivery['id']]) }}" class="inline-flex items-center justify-center rounded-lg bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">
                    {{ $delivery['status'] === 'received' ? 'View receiving record' : 'Record receiving' }}
                </a>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                <h2 class="font-semibold text-slate-900">No replacement deliveries yet</h2>
                <p class="mt-1 text-sm text-slate-500">Supplier replacement shipments will appear here after transfer.</p>
            </div>
        @endforelse
    </div>
@endsection
