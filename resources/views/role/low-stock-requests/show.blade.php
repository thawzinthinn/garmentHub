@extends('layouts.app')

@section('title', 'Material Request Details')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <a href="{{ route('role.low-stock-alerts.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700 hover:text-violet-900">← Material Requests</a>
        <header><p class="text-sm font-semibold text-violet-700">Employee replenishment request</p><h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $requestItem['material'] }}</h1><p class="mt-1 text-sm text-slate-600">{{ $requestItem['code'] }} · {{ $requestItem['employee'] }}</p></header>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-500">Stock at request</dt><dd class="mt-1 text-lg font-bold text-slate-900">{{ number_format($requestItem['stock_at_request'], 3) }} {{ $requestItem['unit'] }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-500">Current stock</dt><dd class="mt-1 text-lg font-bold text-slate-900">{{ number_format($requestItem['current_stock'], 3) }} {{ $requestItem['unit'] }}</dd></div>
                <div class="rounded-xl bg-violet-50 p-4"><dt class="text-xs font-semibold uppercase text-violet-700">Requested quantity</dt><dd class="mt-1 text-lg font-bold text-violet-900">{{ number_format($requestItem['requested_quantity'], 3) }} {{ $requestItem['unit'] }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-500">Needed by</dt><dd class="mt-1 text-lg font-bold text-slate-900">{{ \Illuminate\Support\Carbon::parse($requestItem['needed_by'])->format('M j, Y') }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-500">Request status</dt><dd class="mt-1 font-semibold text-amber-700">{{ \Illuminate\Support\Str::headline($requestItem['status']) }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-500">Requested on</dt><dd class="mt-1 font-semibold text-slate-900">{{ \Illuminate\Support\Carbon::parse($requestItem['created_at'])->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</dd></div>
            </dl>
            <div class="mt-4 rounded-xl border border-slate-200 p-4"><h2 class="text-xs font-semibold uppercase text-slate-500">Employee note</h2><p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $requestItem['note'] ?: 'No note provided.' }}</p></div>
            <div class="mt-6 flex justify-end"><a href="{{ route('role.low-stock-alerts.marketplace', ['roleSlug' => $roleSlug, 'requestId' => $requestItem['id']]) }}" class="rounded-lg bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">Add · Open Supplier Marketplace</a></div>
        </section>
    </div>
@endsection
