@extends('layouts.app')

@section('title', 'Raw Materials & Stock')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Inventory Management</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Raw Materials</h1>
                <p class="mt-1 text-sm text-slate-600">Review accepted supplier deliveries, current stock, and materials assigned to your production plans.</p>
            </div>
        </header>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-slate-900">Business stock balances</h2>
                <p class="mt-1 text-sm text-slate-500">Accepted quantities from goods receiving are added to total stock. Rejected quantities are excluded.</p>
            </header>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Material</th>
                            <th class="px-5 py-3 font-semibold">Recent stock</th>
                            <th class="px-5 py-3 font-semibold">New stock balance</th>
                            <th class="px-5 py-3 font-semibold">Total stock</th>
                            <th class="px-5 py-3 font-semibold">Last received</th>
                            <th class="px-5 py-3 font-semibold">Stock status</th>
                            <th class="px-5 py-3 font-semibold">History</th>
                            <th class="px-5 py-3 font-semibold">Request</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($materialStockBalances as $material)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $material['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $material['code'] }}</p>
                                </td>
                                <td class="px-5 py-4 font-medium text-blue-700">{{ number_format($material['recent_stock'], 3) }} {{ $material['unit'] }}</td>
                                <td class="px-5 py-4 font-medium text-slate-700">{{ number_format($material['new_stock'], 3) }} {{ $material['unit'] }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-900">{{ number_format($material['total_stock'], 3) }} {{ $material['unit'] }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $material['last_received_at'] ? \Illuminate\Support\Carbon::parse($material['last_received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : 'No receipt yet' }}
                                </td>
                                <td class="px-5 py-4">
                                    @if ($material['total_stock'] <= 0)
                                        <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Out of stock</span>
                                    @elseif ($material['is_low_stock'])
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Low stock</span>
                                    @else
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">In stock</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('role.raw-materials.history', ['roleSlug' => $roleSlug, 'material' => $material['id']]) }}"
                                        class="inline-flex items-center whitespace-nowrap rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                        View history
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($material['request_status'])
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold text-blue-700 {{ $material['request_status'] === 'sourcing' ? '' : 'bg-blue-50' }}">{{ $material['request_status'] === 'sourcing' ? 'Owner sourcing' : 'Request sent · Awaiting owner' }}</span>
                                    @elseif ($material['total_stock'] < 50)
                                        <a href="{{ route('role.raw-materials.request.create', ['roleSlug' => $roleSlug, 'material' => $material['id']]) }}" class="inline-flex items-center whitespace-nowrap rounded-lg bg-blue-700 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">Request material</a>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="boxes" class="h-6 w-6" /></div>
                                <p class="mt-3 font-semibold text-slate-900">No business stock recorded yet</p>
                                <p class="mt-1 text-sm text-slate-500">Accepted goods receipts will create or update material stock balances here.</p>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


    </div>
@endsection
