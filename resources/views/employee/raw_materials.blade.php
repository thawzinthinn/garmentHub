@extends('layouts.app')

@section('title', 'Raw Materials')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div><p class="text-sm font-medium text-purple-700">Inventory Management</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Raw Materials</h1><p class="mt-1 text-sm text-slate-500">View your approved business inventory, review stock movements, and track materials used on your production plans.</p></div>

        @if (session('status'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>@endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Available business inventory</h2>
                <p class="mt-1 text-sm text-slate-500">Current stock for materials belonging to your approved business.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Material</th><th class="px-5 py-3">Current stock</th><th class="px-5 py-3">Last received</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Details</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse (($materialStockBalances ?? []) as $stock)
                            <tr>
                                <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $stock['name'] }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $stock['code'] }}</p></td>
                                <td class="px-5 py-4 font-semibold tabular-nums text-slate-900">{{ number_format($stock['total_stock'], 3) }} {{ $stock['unit'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $stock['last_received_at'] ? \Illuminate\Support\Carbon::parse($stock['last_received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y') : 'No receipt yet' }}</td>
                                <td class="px-5 py-4">@if ((float) $stock['total_stock'] <= 0)<span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Out of stock</span>@elseif ($stock['is_low_stock'])<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Low stock</span>@else<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">In stock</span>@endif</td>
                                <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('role.raw-materials.history', ['roleSlug' => request()->route('roleSlug'), 'material' => $stock['id']]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Stock history</a>@if ($stock['is_low_stock'])<a href="{{ route('role.raw-materials.request.create', ['roleSlug' => request()->route('roleSlug'), 'material' => $stock['id']]) }}" class="rounded-lg bg-violet-700 px-3 py-2 text-xs font-semibold text-white hover:bg-violet-800">Request stock</a>@endif</div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center"><p class="font-semibold text-slate-800">No raw materials in business inventory</p><p class="mt-1 text-sm text-slate-500">Materials will appear here after the business owner adds inventory.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @forelse (($materialPlans ?? []) as $plan)
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-purple-700">{{ $plan['plan_number'] }}</p><h2 class="mt-1 text-lg font-bold text-slate-900">{{ $plan['product_name'] }}</h2></div>
                    <span class="rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">Assigned production plan</span>
                </div>
                @if (count($plan['materials']))
                    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-white text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Material</th><th class="px-5 py-3">Required</th><th class="px-5 py-3">Used</th><th class="px-5 py-3">Remaining</th><th class="px-5 py-3">Record Usage</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($plan['materials'] as $material)
                                <tr>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $material['name'] ?? 'Material' }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ number_format($material['required'], 3) }} {{ $material['unit'] }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ number_format($material['used'], 3) }} {{ $material['unit'] }}</td>
                                    <td class="px-5 py-4"><span class="font-semibold {{ $material['remaining'] <= 0 ? 'text-emerald-700' : 'text-amber-700' }}">{{ number_format($material['remaining'], 3) }} {{ $material['unit'] }}</span></td>
                                    <td class="px-5 py-3">
                                        @if ($material['remaining'] > 0)
                                            <form method="POST" action="{{ route('role.production-plans.material-usage', ['roleSlug' => request()->route('roleSlug'), 'plan' => $plan['id']]) }}" class="flex min-w-[340px] flex-wrap items-center gap-2">
                                                @csrf
                                                <input type="hidden" name="material_index" value="{{ $material['index'] }}">
                                                <input type="number" name="quantity" min="0.001" max="{{ $material['remaining'] }}" step="0.001" required placeholder="Quantity" class="w-28 rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
                                                <input type="date" name="used_on" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required class="rounded-lg border border-slate-200 px-2 py-2 text-xs">
                                                <input type="text" name="notes" maxlength="1000" placeholder="Note (optional)" class="w-32 rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
                                                <button type="submit" class="rounded-lg bg-purple-700 px-3 py-2 text-xs font-semibold text-white hover:bg-purple-800">Record</button>
                                            </form>
                                        @else
                                            <span class="text-xs font-medium text-emerald-700">Planned amount used</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table></div>
                @else
                    <div class="px-5 py-8 text-center text-sm text-slate-500">No materials were listed for this production plan.</div>
                @endif

                @if (count($plan['history']))
                    <details class="border-t border-slate-100 px-5 py-4"><summary class="cursor-pointer text-sm font-semibold text-slate-700">Usage history ({{ count($plan['history']) }})</summary><div class="mt-3 space-y-2">@foreach ($plan['history'] as $entry)<div class="flex flex-wrap justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs"><span class="font-medium text-slate-700">{{ $entry['material_name'] }}</span><span class="text-slate-600">{{ number_format((float) $entry['quantity_used'], 3) }} {{ $entry['unit'] }} · {{ \Illuminate\Support\Carbon::parse($entry['used_on'])->format('d M Y') }}{{ $entry['notes'] ? ' · ' . $entry['notes'] : '' }}</span></div>@endforeach</div></details>
                @endif
            </section>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-16 text-center"><span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-50 text-purple-700"><x-icon name="boxes" class="h-7 w-7" /></span><h2 class="mt-4 font-semibold text-slate-800">No production plans assigned</h2><p class="mt-1 text-sm text-slate-500">Materials will appear here when your business owner assigns a plan.</p></div>
        @endforelse
        <p class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-800">This page records usage against materials listed in your assigned plan. It does not adjust warehouse stock.</p>
    </div>
@endsection
