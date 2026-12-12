@extends('layouts.app')

@section('title', __('Payment History'))

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold text-violet-700">{{ __('Payments') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Payment History') }}
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    {{ __('Track buyer payments and supplier verification for your quotations.') }}
                </p>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Payment summary') }}">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Payment records') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($summary['records']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Submitted buyer payments') }}</p>
            </article>
            <article class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Awaiting verification') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-amber-700">{{ number_format($summary['pending']) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Pending supplier review') }}</p>
            </article>
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Confirmed payments') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-violet-700">{{ number_format($summary['verified_amount'], 2) }} MMK</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Verified by suppliers') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Remaining balance') }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                    {{ number_format($summary['remaining_amount'], 2) }} <span class="text-sm font-semibold text-slate-500">MMK</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ __('Across quotations with payment records') }}</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="buyer-payment-history-heading">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 id="buyer-payment-history-heading" class="text-base font-semibold text-slate-900">{{ __('Payment history') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Payment records and supplier verification status for your quotations.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th scope="col" class="px-5 py-3.5 sm:px-6">{{ __('RFQ / Material') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Supplier') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Payment date') }}</th>
                            <th scope="col" class="px-5 py-3.5 text-right">{{ __('Amount paid') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Balance') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Method / Reference') }}</th>
                            <th scope="col" class="px-5 py-3.5">{{ __('Status') }}</th>
                            <th scope="col" class="px-5 py-3.5 text-right">{{ __('Proof') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($buyerPaymentHistory as $payment)
                            <tr class="hover:bg-violet-50/40">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="text-sm font-semibold text-violet-700">{{ $payment->rfq_number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->material_name }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm font-medium text-slate-800">{{ $payment->supplier_name }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-slate-900">
                                    {{ number_format((float) $payment->amount, 2) }} MMK
                                </td>
                                <td class="px-5 py-4 text-sm">
                                    <p class="font-semibold text-slate-900">{{ number_format((float) $payment->remaining_amount, 2) }} MMK</p>
                                    <p class="mt-1 text-xs text-slate-500">of {{ number_format((float) $payment->quotation_total, 2) }} MMK</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    <p>{{ $payment->payment_method }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->transaction_reference ?: '—' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $payment->transaction_status === 'paid' ? 'bg-green-50 text-green-700' : ($payment->transaction_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                        {{ $payment->transaction_status_label }}
                                    </span>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->payment_status }}</p>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ $payment->screenshot_url }}" target="_blank" rel="noopener"
                                        class="text-sm font-semibold text-violet-700 hover:text-violet-900">{{ __('View screenshot') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">
                                    {{ __('No buyer payments have been submitted yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


    </div>
@endsection
