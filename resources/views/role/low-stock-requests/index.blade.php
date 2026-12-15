@extends('layouts.app')

@section('title', 'Material Requests')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header><p class="text-sm font-semibold text-violet-700">Business Owner · Inventory</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Material Requests</h1><p class="mt-1 text-sm text-slate-600">Material replenishment requests submitted by your employees.</p></header>
        @if (session('status'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Material</th><th class="px-5 py-3 font-semibold">Employee</th><th class="px-5 py-3 font-semibold">Stock when requested</th><th class="px-5 py-3 font-semibold">Quantity needed</th><th class="px-5 py-3 font-semibold">Needed by</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $item)
                        <tr class="hover:bg-slate-50"><td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $item['material'] }}</p><p class="text-xs text-slate-500">{{ $item['code'] }}</p></td><td class="px-5 py-4 text-slate-700">{{ $item['employee'] }}</td><td class="px-5 py-4 text-slate-700">{{ number_format($item['stock_at_request'], 3) }} {{ $item['unit'] }}</td><td class="px-5 py-4 font-semibold text-slate-900">{{ number_format($item['requested_quantity'], 3) }} {{ $item['unit'] }}</td><td class="px-5 py-4 text-slate-700">{{ \Illuminate\Support\Carbon::parse($item['needed_by'])->format('M j, Y') }}</td><td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ \Illuminate\Support\Str::headline($item['status']) }}</span></td><td class="px-5 py-4 text-right"><a href="{{ route('role.low-stock-alerts.show', ['roleSlug' => $roleSlug, 'requestId' => $item['id']]) }}" class="rounded-lg border border-violet-200 px-3 py-2 text-xs font-semibold text-violet-700 hover:bg-violet-50">View</a></td></tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center"><p class="font-semibold text-slate-900">No employee material requests</p><p class="mt-1 text-sm text-slate-500">Requests from employees will appear here.</p></td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
