@extends('layouts.app')

@section('title', __('Payment History'))

@section('content')
    <div x-data="{
        proofModalOpen: false,
        proofUrl: '',
        proofRfqNumber: '',
        openProof(url, rfqNumber) {
            this.proofUrl = url;
            this.proofRfqNumber = rfqNumber;
            this.proofModalOpen = true;
        },
        closeProof() {
            this.proofModalOpen = false;
            this.proofUrl = '';
            this.proofRfqNumber = '';
        }
    }" @keydown.escape.window="closeProof()" class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">{{ __('Payments') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Payment History') }}
                </h1>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                    {{ __('Track buyer payments and supplier verification for your quotations.') }}
                </p>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Payment summary') }}">
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Payment records') }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <x-icon name="layers" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($summary['records']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Submitted buyer payments') }}</p>
            </article>
            <article class="rounded-2xl border border-amber-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Awaiting verification') }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <x-icon name="clock-3" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold tracking-tight text-amber-700">{{ number_format($summary['pending']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Pending supplier review') }}</p>
            </article>
            <article class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Confirmed payments') }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <x-icon name="check-circle" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-blue-700">{{ number_format($summary['verified_amount'], 2) }} <span class="text-base">MMK</span></p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Verified by suppliers') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Remaining balance') }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <x-icon name="activity" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-slate-900">
                    {{ number_format($summary['remaining_amount'], 2) }} <span class="text-base font-semibold text-slate-500">MMK</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Across quotations with payment records') }}</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="buyer-payment-history-heading">
            <div class="border-b border-slate-100 px-4 py-4">
                <h2 id="buyer-payment-history-heading" class="text-base font-semibold text-slate-900">{{ __('Payment history') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Payment records and supplier verification status for your quotations.') }}</p>
            </div>
            <div class="grid gap-3 p-4 sm:hidden">
                @forelse ($buyerPaymentHistory as $payment)
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="break-words text-sm font-semibold text-blue-700">{{ $payment->rfq_number }}</p>
                                <p class="mt-1 text-sm font-medium text-slate-800">{{ $payment->material_name }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $payment->transaction_status === 'paid' ? 'bg-green-50 text-green-700' : ($payment->transaction_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ $payment->transaction_status_label }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-slate-50 p-3">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">{{ __('Amount paid') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ number_format((float) $payment->amount, 2) }} MMK</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">{{ __('Balance') }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ number_format((float) $payment->remaining_amount, 2) }} MMK</p>
                                <p class="text-xs text-slate-500">{{ __('of') }} {{ number_format((float) $payment->quotation_total, 2) }} MMK</p>
                            </div>
                        </div>

                        <dl class="mt-3 grid gap-2 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">{{ __('Supplier') }}</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $payment->supplier_name }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">{{ __('Payment date') }}</dt>
                                <dd class="text-right font-medium text-slate-800">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">{{ __('Method') }}</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $payment->payment_method }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">{{ __('Reference') }}</dt>
                                <dd class="max-w-[65%] break-all text-right text-slate-600">{{ $payment->transaction_reference ?: '—' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                            <div>
                                <span class="text-xs font-medium text-slate-600">{{ $payment->payment_status }}</span>
                            </div>
                            <button type="button"
                                @click="openProof($event.currentTarget.dataset.proofUrl, $event.currentTarget.dataset.rfqNumber)"
                                data-proof-url="{{ $payment->screenshot_url }}"
                                data-rfq-number="{{ $payment->rfq_number }}"
                                class="neutral-action inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-lg border border-blue-200 bg-white px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                                aria-label="{{ __('View payment proof for :rfq', ['rfq' => $payment->rfq_number]) }}">
                                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                {{ __('View proof') }}
                            </button>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                        {{ __('No buyer payments have been submitted yet.') }}
                    </p>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full min-w-[1150px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5">{{ __('RFQ / Material') }}</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5">{{ __('Supplier') }}</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5">{{ __('Payment date') }}</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-right">{{ __('Amount paid') }}</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5">{{ __('Balance') }}</th>
                            <th scope="col" class="px-4 py-3.5">{{ __('Method / Reference') }}</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5">{{ __('Status') }}</th>
                            <th scope="col" class="w-[150px] whitespace-nowrap px-4 py-3.5 text-right">{{ __('Proof') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($buyerPaymentHistory as $payment)
                            <tr class="transition-colors hover:bg-blue-50/40">
                                <td class="max-w-[220px] px-4 py-4">
                                    <p class="break-words text-sm font-semibold text-blue-700">{{ $payment->rfq_number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->material_name }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-800">{{ $payment->supplier_name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-semibold text-slate-900">
                                    {{ number_format((float) $payment->amount, 2) }} MMK
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm">
                                    <p class="font-semibold text-slate-900">{{ number_format((float) $payment->remaining_amount, 2) }} MMK</p>
                                    <p class="mt-1 text-xs text-slate-500">of {{ number_format((float) $payment->quotation_total, 2) }} MMK</p>
                                </td>
                                <td class="max-w-[190px] px-4 py-4 text-sm text-slate-700">
                                    <p>{{ $payment->payment_method }}</p>
                                    <p class="mt-1 break-all text-xs text-slate-500">{{ $payment->transaction_reference ?: '—' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $payment->transaction_status === 'paid' ? 'bg-green-50 text-green-700' : ($payment->transaction_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                        {{ $payment->transaction_status_label }}
                                    </span>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->payment_status }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-right">
                                    <button type="button"
                                        @click="openProof($event.currentTarget.dataset.proofUrl, $event.currentTarget.dataset.rfqNumber)"
                                        data-proof-url="{{ $payment->screenshot_url }}"
                                        data-rfq-number="{{ $payment->rfq_number }}"
                                        class="neutral-action inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-white px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                                        aria-label="{{ __('View payment proof for :rfq', ['rfq' => $payment->rfq_number]) }}">
                                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                        {{ __('View proof') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">
                                    {{ __('No buyer payments have been submitted yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <template x-teleport="body">
            <div x-show="proofModalOpen" x-cloak x-transition.opacity
                class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/70 p-4"
                @click.self="closeProof()">
            <section x-show="proofModalOpen" x-transition
                class="flex h-[85vh] max-h-[85vh] w-fit max-w-[90vw] flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
                role="dialog" aria-modal="true" aria-labelledby="payment-proof-title">
                <header class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-3">
                    <div class="min-w-0">
                        <h2 id="payment-proof-title" class="font-semibold text-slate-900">{{ __('Payment proof') }}</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500" x-text="proofRfqNumber"></p>
                    </div>
                    <button type="button" @click="closeProof()"
                        class="neutral-action ml-4 flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xl text-slate-500 transition hover:bg-slate-100"
                        aria-label="{{ __('Close payment proof') }}">
                        &times;
                    </button>
                </header>
                <div class="flex min-h-0 w-fit max-w-[90vw] flex-1 items-center justify-center self-center bg-slate-100 p-3 sm:p-5">
                    <img :src="proofUrl" :alt="'Payment proof for ' + proofRfqNumber"
                        class="max-h-[75vh] max-w-[85vw] object-contain">
                </div>
            </section>
            </div>
        </template>

    </div>
@endsection
