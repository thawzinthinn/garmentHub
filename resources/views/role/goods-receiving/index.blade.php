@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-medium text-violet-700">Inventory Management</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Goods Receiving</h1>
            <p class="mt-2 text-sm text-slate-600">Review supplier transfers for your business, then accept or reject each
                delivery.</p>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}
            </div>
        @endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Supplier Transfers</h2>
                <p class="mt-1 text-sm text-slate-500">Paid and partially paid requests appear here after the supplier marks
                    them as transferred.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] divide-y divide-slate-200 text-sm">
                    <caption class="sr-only">Supplier transfers</caption>
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-3">RFQ / Material</th>
                            <th scope="col" class="px-4 py-3">Supplier</th>
                            <th scope="col" class="px-4 py-3">Quantity</th>
                            <th scope="col" class="px-4 py-3">Deadline</th>
                            <th scope="col" class="px-4 py-3">Delivery Address</th>
                            <th scope="col" class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transferredRequests as $request)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-violet-700">{{ $request['reference'] }}</p>
                                    <div class="mt-2 space-y-2">
                                        @foreach ($request['items'] as $item)
                                            <div>
                                                <p class="text-sm font-medium text-slate-800">{{ $item['name'] }}</p>
                                                @if (!empty($item['colors']))
                                                    <div class="mt-1 flex flex-wrap gap-1">
                                                        @foreach ($item['colors'] as $color)
                                                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">
                                                                <span class="h-2.5 w-2.5 rounded-full border border-slate-300" style="background-color: {{ $color['code'] ?: '#e2e8f0' }}"></span>
                                                                {{ $color['name'] }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $request['supplier'] }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    @foreach ($request['items'] as $item)
                                        <p>{{ number_format($item['quantity'], 3) }} {{ $item['unit'] }}</p>
                                    @endforeach
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                    {{ $request['delivery_date'] ? \Illuminate\Support\Carbon::parse($request['delivery_date'])->format('M j, Y') : '—' }}
                                </td>
                                <td class="max-w-xs px-4 py-3 text-slate-600">
                                    {{ $request['delivery_address'] ?: '—' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('role.goods-receiving.show', ['roleSlug' => $roleSlug, 'quotation' => $request['id']]) }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2">
                                        {{ $request['receipt_status'] === 'pending' ? 'Record receiving' : 'View record' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                        <x-icon name="package-check" class="h-6 w-6" />
                                    </div>
                                    <h3 class="mt-3 font-semibold text-slate-900">No supplier transfers yet</h3>
                                    <p class="mt-1 text-sm text-slate-500">Supplier transfers for your approved business will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
@endsection
