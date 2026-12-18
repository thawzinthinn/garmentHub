@extends('layouts.app')

@section('title', 'Shipment Details')

@section('content')
    <main class="min-h-[calc(100vh-4.5rem)] space-y-6 bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
        <div class="space-y-6">
        <a href="{{ route('role.shipments-delivery.index', ['roleSlug' => $roleSlug]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span aria-hidden="true">&larr;</span> Shipments &amp; Delivery</a>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="flex flex-col gap-4 bg-gradient-to-r from-blue-50 via-white to-white px-5 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Shipment details</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ $shipment['rfq_ref'] }}</h1>
                    <p class="mt-1 text-sm text-slate-600"><span class="font-medium">{{ $shipment['quotation_ref'] }}</span><span class="px-2 text-slate-300">&middot;</span>{{ $shipment['buyer'] }}</p>
                </div>
                <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-sm font-semibold {{ $shipment['transfer_status'] === 'transferred' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $shipment['transfer_status'] === 'transferred' ? 'Transferred' : 'Ready to transfer' }}</span>
            </header>

            <div class="grid gap-3 border-y border-slate-100 bg-slate-50/70 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Accepted payment</p>
                    <p class="mt-2 text-lg font-bold tabular-nums text-emerald-700">MMK {{ number_format($shipment['accepted_amount'], 2) }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Order total</p>
                    <p class="mt-2 text-lg font-bold tabular-nums text-slate-900">MMK {{ number_format($shipment['total_amount'], 2) }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Delivery date</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $shipment['delivery_date'] ? \Illuminate\Support\Carbon::parse($shipment['delivery_date'])->format('j M Y') : 'Date not specified' }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deliver to</p>
                    <p class="mt-2 font-semibold leading-5 text-slate-900">{{ $shipment['delivery_address'] ?: 'Address not provided' }}</p>
                </div>
            </div>
            <section class="border-b border-slate-100">
                <div class="flex items-center justify-between gap-3 px-5 py-4 sm:px-7"><div><h2 class="font-bold text-slate-900">Materials</h2><p class="mt-0.5 text-sm text-slate-500">Items and quoted amounts in this shipment</p></div><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ count($shipment['items']) }} {{ \Illuminate\Support\Str::plural('item', count($shipment['items'])) }}</span></div>
                <div class="divide-y divide-slate-100">
                    @foreach ($shipment['items'] as $item)
                        <div class="flex flex-col gap-3 px-5 py-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $item['name'] }}</h3>
                                <p class="mt-0.5 text-sm text-slate-500">{{ number_format($item['quantity'], 3) }} {{ $item['unit'] }}</p>
                                @if ($item['colors'])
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
                            <div class="rounded-lg bg-blue-50 px-3.5 py-2.5 sm:min-w-48 sm:text-right"><p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Amount</p><p class="mt-0.5 font-bold tabular-nums text-slate-900">MMK {{ number_format($item['total'], 2) }}</p></div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section>
                <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 sm:px-7">
                    <h2 class="font-bold text-slate-900">Business owner receipt</h2>
                    @if ($shipment['goods_receipt'])
                        <span class="text-sm text-slate-500">{{ \Illuminate\Support\Carbon::parse($shipment['goods_receipt']['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }} <span class="px-1">&middot;</span> {{ \Illuminate\Support\Str::headline($shipment['goods_receipt']['decision']) }}</span>
                    @endif
                </div>

                @if ($shipment['goods_receipt'])
                    @if ($shipment['goods_receipt']['damage_review_pending'])
                        <p class="border-t border-amber-200 bg-amber-50 px-5 py-4 text-sm font-medium text-amber-900 sm:px-7">The business owner is reviewing the reported damaged materials. The receipt details will appear here after the owner requests a supplier response.</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr>
                                <th class="px-5 py-3 font-semibold sm:px-7">Material</th><th class="px-4 py-3 font-semibold">Ordered</th><th class="px-4 py-3 font-semibold">Received</th><th class="px-4 py-3 font-semibold">Accepted</th><th class="px-4 py-3 font-semibold">Rejected</th><th class="px-4 py-3 font-semibold">Remaining</th><th class="px-5 py-3 font-semibold sm:px-7">Rejection reason</th>
                            </tr></thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($shipment['goods_receipt']['items'] as $item)
                                    <tr class="align-top">
                                        <td class="px-5 py-4 font-semibold text-slate-900 sm:px-7">{{ $item['name'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">{{ number_format($item['order_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">{{ number_format($item['received_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 font-semibold text-emerald-700">{{ number_format($item['accepted_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 font-semibold text-rose-700">{{ $shipment['goods_receipt']['damage_review_pending'] ? 'Pending review' : number_format($item['rejected_quantity'], 3) . ' ' . $item['unit'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 font-semibold text-amber-700">{{ number_format($item['remaining_quantity'], 3) }} {{ $item['unit'] }}</td>
                                        <td class="max-w-xs whitespace-normal px-5 py-4 text-rose-800 sm:px-7">{{ $shipment['goods_receipt']['damage_review_pending'] ? 'Details will be available after the business owner requests a supplier response.' : ($item['rejected_quantity'] > 0 ? ($item['rejection_reason'] ?: 'No reason recorded') : '—') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    @if ($shipment['goods_receipt']['response'])
                        <div class="border-t border-blue-100 bg-blue-50 px-5 py-4 sm:px-7">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Your response</p>
                                    <p class="mt-1 font-semibold text-blue-950">{{ match ($shipment['goods_receipt']['response']) {
                                        'confirm_remaining_delivery' => 'Confirmed remaining delivery',
                                        'partial_delivery' => 'Partial delivery',
                                        'unable_to_deliver_now' => 'Unable to deliver now',
                                        default => \Illuminate\Support\Str::headline($shipment['goods_receipt']['response']),
                                    } }}</p>
                                    @if ($shipment['goods_receipt']['response_note'])
                                        <p class="mt-1 text-sm text-blue-800">{{ $shipment['goods_receipt']['response_note'] }}</p>
                                    @endif
                                </div>
                                @if ($shipment['goods_receipt']['expected_remaining_delivery_date'])
                                    <p class="text-sm font-semibold text-blue-900">Expected remaining delivery: {{ \Illuminate\Support\Carbon::parse($shipment['goods_receipt']['expected_remaining_delivery_date'])->format('M j, Y') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($shipment['goods_receipt']['damage_reviewed_at'])
                        <div class="border-t border-emerald-100 bg-emerald-50 px-5 py-3 text-sm text-emerald-900 sm:px-7">
                            <p class="font-semibold">Business owner reviewed this damage report and forwarded it to you.</p>
                            @if ($shipment['goods_receipt']['damage_review_note'])
                                <p class="mt-1"><span class="font-semibold">Owner note:</span> {{ $shipment['goods_receipt']['damage_review_note'] }}</p>
                            @endif
                        </div>
                    @endif

                    @if ($shipment['goods_receipt']['remaining_quantity'] > 0 && !$shipment['goods_receipt']['damage_review_pending'])
                        <form method="POST" action="{{ route('role.shipments-delivery.response', ['roleSlug' => $roleSlug, 'quotation' => $shipment['id']]) }}" class="space-y-4 border-t border-slate-100 px-5 py-5 sm:px-7">
                            @csrf
                            <div class="grid gap-4 lg:grid-cols-2">
                                <fieldset>
                                    <legend class="mb-2 text-sm font-semibold text-slate-800">Delivery response</legend>
                                    <div class="space-y-2">
                                        @foreach ([
                                            'confirm_remaining_delivery' => 'Confirm remaining delivery',
                                            'partial_delivery' => 'Partial delivery',
                                            'unable_to_deliver_now' => 'Unable to deliver now',
                                        ] as $value => $label)
                                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 transition hover:border-blue-300 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                                <input type="radio" name="delivery_response" value="{{ $value }}" @checked(old('delivery_response', $shipment['goods_receipt']['response']) === $value) required class="text-blue-700 focus:ring-blue-500">
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                                <div class="space-y-3">
                                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-800">Expected date for remaining quantity</span><input type="date" name="expected_remaining_delivery_date" value="{{ old('expected_remaining_delivery_date', $shipment['goods_receipt']['expected_remaining_delivery_date']) }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></label>
                                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-800">Note <span class="font-normal text-slate-400">(optional)</span></span><textarea name="delivery_response_note" rows="3" maxlength="1000" placeholder="Add a short delivery update" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('delivery_response_note', $shipment['goods_receipt']['response_note']) }}</textarea></label>
                                </div>
                            </div>
                                    <div class="flex justify-end border-t border-slate-100 pt-4"><button type="submit" class="rounded-xl bg-gradient-to-b from-[#005BFF] to-[#004FE0] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#004FE0] hover:to-[#003FB8]">{{ $shipment['goods_receipt']['response'] ? 'Update response' : 'Send response' }}</button></div>
                        </form>
                    @else
                        <p class="border-t border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 sm:px-7">All ordered quantities have been accepted.</p>
                    @endif
                @else
                    <p class="border-t border-slate-100 px-5 py-5 text-sm text-slate-500 sm:px-7">The business owner has not recorded the receipt yet.</p>
                @endif
            </section>
        </article>
        </div>
    </main>
@endsection
