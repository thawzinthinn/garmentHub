@extends('layouts.app')

@section('title', __('Make Payment'))

@section('content')
    @php
        $items = collect($rfq['items'] ?? []);
        $materialNames = $items->pluck('name')->filter()->join(', ');
        $paymentOptions = collect($quotation['payment_options'] ?? []);
    @endphp

    <main>
        <div class="mx-auto max-w-7xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg shadow-slate-200/60">
            <header class="bg-blue-900 px-5 py-4 text-white sm:px-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold tracking-wide text-blue-200 sm:text-sm">{{ $rfq['ref'] ?? $rfq['rfq_number'] ?? __('RFQ') }}</p>
                        <h1 class="mt-1 text-xl font-bold tracking-tight sm:text-2xl">{{ __('Make Payment') }}</h1>
                        <p class="mt-1 text-sm text-blue-100">{{ __('Enter the transaction details for this supplier payment.') }}</p>
                    </div>
                    <a href="{{ route('rfqs.index', ['roleSlug' => $roleSlug]) }}"
                        class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-white/30 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/70">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6M9 12h12" />
                        </svg>
                        {{ __('Back to My RFQs') }}
                    </a>
                </div>
            </header>

            <div class="grid gap-4 bg-slate-50/70 p-4 sm:p-5 lg:grid-cols-[0.9fr_1.1fr]">
                <section class="space-y-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-4">
                        <h2 class="text-sm font-bold text-slate-900">{{ __('Payment summary') }}</h2>
                        <dl class="mt-3 divide-y divide-slate-100">
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-xs text-slate-500">{{ __('Supplier') }}</dt>
                                <dd class="text-right text-xs font-semibold text-slate-900">{{ $quotation['supplier'] ?? $rfq['supplier'] ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-xs text-slate-500">{{ __('Material / Item') }}</dt>
                                <dd class="text-right text-xs font-semibold text-slate-900">{{ $materialNames ?: ($rfq['item'] ?? '—') }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-xs text-slate-500">{{ __('Quotation total') }}</dt>
                                <dd class="text-right text-xs font-semibold text-slate-900">MMK {{ number_format((float) ($quotation['total_amount'] ?? 0), 2) }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-xs text-slate-500">{{ __('Available to pay') }}</dt>
                                <dd class="text-right text-sm font-bold text-blue-700">MMK {{ number_format((float) $quotation['available_amount'], 2) }}</dd>
                            </div>
                        </dl>
                        @if ((float) ($quotation['pending_amount'] ?? 0) > 0)
                            <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs leading-5 text-amber-800">
                                {{ __('MMK :amount is awaiting supplier verification and is excluded from the available amount.', ['amount' => number_format((float) $quotation['pending_amount'], 2)]) }}
                            </p>
                        @endif
                    </div>

                    @if ($paymentOptions->isNotEmpty())
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <h2 class="text-sm font-bold text-slate-900">{{ __('Supplier payment details') }}</h2>
                            <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                                @foreach ($paymentOptions as $option)
                                    <div class="flex min-w-0 items-center gap-3 rounded-lg bg-slate-50 p-3">
                                        @if (!empty($option['image_url']))
                                            <img src="{{ $option['image_url'] }}" alt="{{ $option['payment_name'] ?? __('Payment QR') }}" class="h-14 w-14 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1">
                                        @endif
                                        <div class="min-w-0 text-xs">
                                            <p class="font-semibold text-slate-900">{{ $option['payment_name'] ?? __('Payment method') }}</p>
                                            @if (!empty($option['account_holder_name']))<p class="mt-1 break-words text-slate-600">{{ __('Account holder: :name', ['name' => $option['account_holder_name']]) }}</p>@endif
                                            @if (!empty($option['account_number']))<p class="mt-1 break-all text-slate-600">{{ __('Account number: :number', ['number' => $option['account_number']]) }}</p>@endif
                                            @if (!empty($option['image_url']))
                                                <a href="{{ $option['image_url'] }}" download
                                                    class="mt-2 inline-flex font-semibold text-blue-700 hover:text-blue-900">
                                                    {{ __('Download QR image') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                    <h2 class="text-base font-bold text-slate-900">{{ __('Transaction details') }}</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ __('Submit payment information for supplier verification.') }}</p>

                    @if ($errors->any())
                        <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-800" role="alert">
                            <p class="font-semibold">{{ __('Please check the details below.') }}</p>
                            <ul class="mt-1 list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('rfqs.payment-records.store', ['id' => $rfq['id']]) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="roleSlug" value="{{ $roleSlug }}">
                        <input type="hidden" name="quotation_id" value="{{ $quotation['id'] }}">

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="amount" class="block text-xs font-semibold text-slate-700">{{ __('Amount paid') }} <span class="text-red-600">*</span></label>
                                <div class="relative mt-1.5">
                                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-medium text-slate-500">MMK</span>
                                    <input id="amount" name="amount" type="number" min="0.01" max="{{ number_format((float) $quotation['available_amount'], 2, '.', '') }}" step="0.01" value="{{ old('amount') }}" required class="w-full rounded-lg border border-slate-300 py-2.5 pl-12 pr-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100" aria-describedby="amount-hint">
                                </div>
                                <p id="amount-hint" class="mt-1 text-[11px] text-slate-500">{{ __('Maximum available: MMK :amount', ['amount' => number_format((float) $quotation['available_amount'], 2)]) }}</p>
                            </div>
                            <div>
                                <label for="payment_method" class="block text-xs font-semibold text-slate-700">{{ __('Payment method') }} <span class="text-red-600">*</span></label>
                                <select id="payment_method" name="payment_method" required class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">{{ __('Select payment method') }}</option>
                                    @foreach (($quotation['methods'] ?? []) as $method)
                                        <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="transaction_reference" class="block text-xs font-semibold text-slate-700">{{ __('Transaction reference') }}</label>
                                <input id="transaction_reference" name="transaction_reference" type="text" maxlength="150" value="{{ old('transaction_reference') }}" placeholder="{{ __('Transaction ID or reference') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>
                            <div>
                                <label for="paid_at" class="block text-xs font-semibold text-slate-700">{{ __('Payment date') }} <span class="text-red-600">*</span></label>
                                <input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>

                        <div>
                            <label for="screenshot" class="block text-xs font-semibold text-slate-700">{{ __('Transaction screenshot') }} <span class="text-red-600">*</span></label>
                            <input id="screenshot" name="screenshot" type="file" accept="image/png,image/jpeg" required class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-1 text-[11px] text-slate-500">{{ __('PNG or JPG, maximum 5 MB.') }}</p>
                        </div>

                        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('rfqs.index', ['roleSlug' => $roleSlug]) }}" class="cancel-button inline-flex justify-center rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Cancel') }}</a>
                            <button type="submit" class="inline-flex justify-center rounded-lg bg-green-600 px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">{{ __('Submit Payment') }}</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>
@endsection
