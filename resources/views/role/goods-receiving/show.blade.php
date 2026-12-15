@extends('layouts.app')

@section('title', 'Transfer Details')

@section('content')
    <div class="min-h-screen bg-slate-50 px-4 py-5 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            <a href="{{ route('role.goods-receiving.index', ['roleSlug' => $roleSlug]) }}"
                class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-violet-700">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M17 10a.75.75 0 01-.75.75H5.56l3.22 3.22a.75.75 0 11-1.06 1.06l-4.5-4.5a.75.75 0 010-1.06l4.5-4.5a.75.75 0 111.06 1.06l-3.22 3.22h10.69A.75.75 0 0117 10z"
                        clip-rule="evenodd" />
                </svg>
                Back to supplier transfers
            </a>

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- One unified frame containing all transfer information --}}
            <main class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- Header --}}
                <header
                    class="flex flex-col justify-between gap-3 border-b border-slate-200 bg-gradient-to-r from-violet-50 to-white px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-violet-700">Inventory management
                        </div>
                        <h1 class="mt-1 text-xl font-bold text-slate-900">Transfer details</h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Reference: <span class="font-semibold text-slate-700">{{ $transfer['reference'] }}</span>
                        </p>
                    </div>

                    @if ($transfer['receipt_status'] === 'accepted')
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Accepted
                        </span>
                    @elseif ($transfer['receipt_status'] === 'partially_accepted')
                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span> Partially accepted
                        </span>
                    @elseif ($transfer['receipt_status'] === 'partially_received')
                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                            <span class="h-2 w-2 rounded-full bg-blue-500"></span> Partially received
                        </span>
                    @elseif ($transfer['receipt_status'] === 'rejected')
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-rose-100 px-3 py-1.5 text-xs font-semibold text-rose-700">
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span> Rejected
                        </span>
                    @else
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span> Awaiting review
                        </span>
                    @endif
                </header>

                <div class="grid lg:grid-cols-12">

                    {{-- Main information --}}
                    <div class="space-y-5 p-5 sm:p-6 lg:col-span-8">

                        {{-- Transfer information --}}
                        <section>
                            <div class="mb-3 flex items-center justify-between">
                                <h2 class="text-sm font-bold text-slate-900">Transfer information</h2>
                                <span class="text-xs text-slate-400">Supplier delivery summary</span>
                            </div>

                            <div class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 xl:grid-cols-3">
                                <div class="rounded-lg bg-slate-50 p-3">
                                    <p class="text-xs text-slate-500">Supplier</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $transfer['supplier'] }}</p>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-3">
                                    <p class="text-xs text-slate-500">Business</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $transfer['business'] }}</p>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-3">
                                    <p class="text-xs text-slate-500">Transferred date</p>
                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        {{ $transfer['transferred_at'] ? \Illuminate\Support\Carbon::parse($transfer['transferred_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '—' }}
                                    </p>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-3">
                                    <p class="text-xs text-slate-500">Expected delivery</p>
                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        {{ $transfer['delivery_date'] ? \Illuminate\Support\Carbon::parse($transfer['delivery_date'])->format('M j, Y') : '—' }}
                                    </p>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-3 sm:col-span-2 xl:col-span-2">
                                    <p class="text-xs text-slate-500">Delivery address</p>
                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        {{ $transfer['delivery_address'] ?: '—' }}</p>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-3 sm:col-span-2 xl:col-span-1">
                                    <p class="text-xs text-slate-500">Receiving status</p>
                                    @if ($transfer['received_at'])
                                        <p class="mt-1 text-sm font-medium text-emerald-700">
                                            {{ \Illuminate\Support\Str::headline($transfer['receipt_status']) }} ·
                                            {{ \Illuminate\Support\Carbon::parse($transfer['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}
                                        </p>
                                    @else
                                        <p class="mt-1 text-sm font-medium text-slate-800">
                                            {{ ucfirst($transfer['receipt_status']) }}</p>
                                    @endif
                                </div>
                            </div>
                        </section>

                        {{-- Materials --}}
                        <section>
                            <div class="mb-3 flex items-center justify-between">
                                <h2 class="text-sm font-bold text-slate-900">Transferred materials</h2>
                                <span class="rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                    {{ count($transfer['items']) }}
                                    {{ count($transfer['items']) === 1 ? 'item' : 'items' }}
                                </span>
                            </div>

                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                @if (count($transfer['items']))
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($transfer['items'] as $item)
                                            <div
                                                class="flex flex-col justify-between gap-3 px-4 py-3 sm:flex-row sm:items-center">
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-slate-800">{{ $item['name'] }}</p>
                                                    @if (!empty($item['colors']))
                                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                                            @foreach ($item['colors'] as $color)
                                                                <span
                                                                    class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">
                                                                    <span
                                                                        class="h-2.5 w-2.5 rounded-full border border-slate-300"
                                                                        style="background-color: {{ $color['code'] ?: '#e2e8f0' }}"></span>
                                                                    {{ $color['name'] }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="shrink-0 rounded-lg bg-slate-50 px-3 py-2 sm:min-w-36">
                                                    <p class="text-xs text-slate-500">Order quantity</p>
                                                    <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">
                                                        {{ number_format($item['order_quantity'], 3) }}
                                                        <span class="font-medium text-slate-500">{{ $item['unit'] }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            @if ($item['receipt'])
                                                <div class="grid grid-cols-2 gap-2 border-t border-slate-100 bg-slate-50 px-4 py-3 text-xs sm:grid-cols-5">
                                                    <p class="text-slate-600">Received: <strong class="text-slate-900">{{ number_format((float) $item['receipt']['received_quantity'], 3) }}</strong></p>
                                                    <p class="text-slate-600">Added to stock: <strong class="text-emerald-700">{{ number_format((float) $item['receipt']['accepted_quantity'], 3) }}</strong></p>
                                                    <p class="text-slate-600">Rejected: <strong class="text-rose-700">{{ number_format((float) $item['receipt']['rejected_quantity'], 3) }}</strong></p>
                                                    @if ($item['receipt']['new_stock'] !== null)
                                                        <p class="text-slate-600">Stock balance: <strong class="text-slate-900">{{ number_format((float) $item['receipt']['new_stock'], 3) }}</strong></p>
                                                    @endif
                                                    @if ($item['receipt']['rejection_reason'])
                                                        <p class="col-span-2 text-slate-500 sm:col-span-1">{{ $item['receipt']['rejection_reason'] }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <p class="px-4 py-8 text-center text-sm text-slate-500">No material line details
                                        available.</p>
                                @endif
                            </div>
                        </section>

                        {{-- Notes --}}
                        <section>
                            <h2 class="mb-3 text-sm font-bold text-slate-900">Notes</h2>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-200 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Supplier note
                                    </p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-5 text-slate-700">
                                        {{ $transfer['transfer_note'] ?: 'No supplier note provided.' }}
                                    </p>
                                </div>
                                <div class="rounded-xl border border-slate-200 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Receiving review
                                        note</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-5 text-slate-700">
                                        {{ $transfer['receipt_note'] ?: 'No receiving review note provided.' }}
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Right-side receiving panel, inside the same outer frame --}}
                    <aside
                        class="border-t border-slate-200 bg-slate-50/70 p-5 sm:p-6 lg:sticky lg:top-6 lg:col-span-4 lg:self-start lg:border-l lg:border-t-0">
                        <h2 class="text-base font-bold text-slate-900">Record goods received</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">
                            Count the items delivered. Record damaged or incorrect units as rejected.
                        </p>

                        @if ($transfer['receipt_status'] === 'pending')
                            <form method="POST"
                                action="{{ route('role.goods-receiving.receive', ['roleSlug' => $roleSlug, 'quotation' => $transfer['id']]) }}"
                                class="mt-4 space-y-3">
                                @csrf
                                <div class="flex gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-3 text-xs leading-5 text-blue-900">
                                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                                    <span>Received quantity is the physical count. Rejected quantity is part of that count. Accepted quantity updates as you enter values.</span>
                                </div>

                                @foreach ($transfer['items'] as $index => $item)
                                    <section x-data="{ received: @js((float) old('received_quantity.' . $item['quotation_item_id'], 0)), rejected: @js((float) old('rejected_quantity.' . $item['quotation_item_id'], 0)) }" class="rounded-xl border border-slate-200 bg-white p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-sm font-semibold text-slate-900">{{ $item['name'] }}</p>
                                                <p class="mt-0.5 text-xs text-slate-500">Order quantity: {{ number_format($item['order_quantity'], 3) }} {{ $item['unit'] }}</p>
                                                @if (!empty($item['colors']))
                                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                                        @foreach ($item['colors'] as $color)
                                                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">
                                                                <span class="h-2.5 w-2.5 rounded-full border border-slate-300" style="background-color: {{ $color['code'] ?: '#e2e8f0' }}"></span>
                                                                {{ $color['name'] }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Item {{ $index + 1 }}</span>
                                        </div>
                                        <div class="mt-3 grid grid-cols-2 gap-2">
                                            <label class="text-xs font-medium text-slate-600">
                                                Received {{ $item['unit'] }}
                                                <input type="number" name="received_quantity[{{ $item['quotation_item_id'] }}]" min="0" max="{{ $item['order_quantity'] }}" step="0.001" x-model.number="received" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2.5 text-sm text-slate-900 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100">
                                            </label>
                                            <label class="text-xs font-medium text-slate-600">
                                                Rejected {{ $item['unit'] }}
                                                <input type="number" name="rejected_quantity[{{ $item['quotation_item_id'] }}]" min="0" max="{{ $item['order_quantity'] }}" step="0.001" x-bind:max="received" x-model.number="rejected" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2.5 text-sm text-slate-900 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100">
                                            </label>
                                        </div>
                                        <div class="mt-3 flex items-center justify-between rounded-lg bg-emerald-50 px-3 py-2">
                                            <span class="text-xs font-medium text-emerald-800">Accepted quantity</span>
                                            <strong class="text-sm tabular-nums text-emerald-800" x-text="`${Math.max(0, Number(received || 0) - Number(rejected || 0)).toFixed(3)} {{ $item['unit'] }}`"></strong>
                                        </div>
                                        <label class="mt-2 block text-xs font-medium text-slate-600">
                                            Rejection reason <span class="font-normal text-slate-400">(required when rejecting quantity)</span>
                                            <input type="text" name="rejection_reason[{{ $item['quotation_item_id'] }}]" maxlength="500" value="{{ old('rejection_reason.' . $item['quotation_item_id']) }}" placeholder="e.g. damaged, incorrect color, or poor quality" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm text-slate-900 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100">
                                        </label>
                                    </section>
                                @endforeach

                                <label for="receipt-note" class="block text-xs font-semibold text-slate-700">
                                    Overall receiving note <span class="font-normal text-slate-400">(Optional)</span>
                                    <textarea id="receipt-note" name="receipt_note" maxlength="2000" rows="3" placeholder="Add a note about the delivery..." class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:ring-2 focus:ring-violet-100">{{ old('receipt_note') }}</textarea>
                                </label>

                                <section class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                    <label class="flex cursor-pointer items-start gap-2.5 text-sm font-semibold text-slate-800">
                                        <input type="checkbox" name="request_supplier_update" value="1" @checked(old('request_supplier_update')) class="mt-0.5 rounded border-slate-300 text-violet-700 focus:ring-violet-500">
                                        <span>Request a delivery update from the supplier</span>
                                    </label>
                                    <p class="ml-6 mt-1 text-xs leading-5 text-slate-600">The supplier will be asked to confirm the remaining delivery, report a partial delivery, or say they cannot deliver now.</p>
                                    <label for="supplier-response-request-note" class="mt-3 block text-xs font-semibold text-slate-700">
                                        Message to supplier <span class="font-normal text-slate-400">(Optional)</span>
                                        <textarea id="supplier-response-request-note" name="supplier_response_request_note" maxlength="1000" rows="2" placeholder="Ask for an update about the remaining quantity" class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:ring-2 focus:ring-violet-100">{{ old('supplier_response_request_note') }}</textarea>
                                    </label>
                                </section>

                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-800 focus:outline-none focus:ring-4 focus:ring-violet-200">
                                    Save receiving record
                                </button>
                            </form>
                        @else
                            <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
                                <p class="text-sm font-semibold text-slate-800">Review completed</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    This transfer has already been {{ $transfer['receipt_status'] }}. No further review
                                    action is available.
                                </p>
                            </div>
                        @endif
                    </aside>
                </div>
            </main>
        </div>
    </div>
@endsection
