@extends('layouts.app')

@section('title', 'Request Material')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <a href="{{ route('role.raw-materials.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700 hover:text-violet-900">← Back to Raw Materials</a>
        <header><p class="text-sm font-semibold text-violet-700">Inventory</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Request {{ $material->material_name }}</h1><p class="mt-1 text-sm text-slate-600">Send the replenishment quantity and date needed to your Business Owner.</p></header>
        @if ($errors->any())<div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold uppercase text-slate-500">Current stock</p><p class="mt-1 text-lg font-bold text-slate-900">{{ number_format((float) $material->total_stock, 3) }} {{ $material->unit_symbol ?: $material->unit_name }}</p></div>
                <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold uppercase text-slate-500">Stock status</p><p class="mt-1 font-bold {{ (float) $material->total_stock <= 0 ? 'text-rose-700' : 'text-amber-700' }}">{{ (float) $material->total_stock <= 0 ? 'Out of stock' : 'Low stock' }}</p></div>
            </div>
            <form method="POST" action="{{ route('role.raw-materials.request.store', ['roleSlug' => $roleSlug, 'material' => $material->id]) }}" class="mt-6 space-y-4">
                @csrf
                <label class="block text-sm font-semibold text-slate-700">Quantity needed ({{ $material->unit_symbol ?: $material->unit_name }})<input type="number" name="requested_quantity" min="0.001" step="0.001" value="{{ old('requested_quantity', $suggestedQuantity) }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900"></label>
                <label class="block text-sm font-semibold text-slate-700">Needed by date<input type="date" name="needed_by" min="{{ now()->toDateString() }}" value="{{ old('needed_by') }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900"></label>
                <label class="block text-sm font-semibold text-slate-700">Note <span class="font-normal text-slate-400">(optional)</span><textarea name="note" rows="3" maxlength="1000" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900">{{ old('note') }}</textarea></label>
                <div class="flex justify-end"><button type="submit" class="rounded-lg bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">Send request</button></div>
            </form>
        </section>
    </div>
@endsection
