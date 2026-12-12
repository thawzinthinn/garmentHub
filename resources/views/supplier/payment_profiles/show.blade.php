@extends('layouts.app')
@section('title', 'Payment Account Details')
@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <a href="{{ route('supplier.payment_profiles.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700">← Payment Accounts</a>
                <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $profileData['payment_name'] ?: 'Payment Account' }}</h1>
                <p class="mt-1 text-sm text-slate-500">Account details that buyers see for quotations where you selected this account.</p>
            </div>
            <a href="{{ route('supplier.payment_profiles.edit', ['roleSlug' => $roleSlug, 'profile' => $profile->id]) }}" class="rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white">Edit Account</a>
        </header>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <dl class="grid gap-5 sm:grid-cols-2">
                <div><dt class="text-sm text-slate-500">Payment name</dt><dd class="mt-1 font-semibold text-slate-900">{{ $profileData['payment_name'] ?: '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Account holder name</dt><dd class="mt-1 font-semibold text-slate-900">{{ $profileData['account_holder_name'] ?: '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Account number</dt><dd class="mt-1 font-semibold text-slate-900">{{ $profileData['account_number'] ?: '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Created</dt><dd class="mt-1 font-semibold text-slate-900">{{ $profile->created_at?->format('d M Y') ?? '—' }}</dd></div>
            </dl>
            @if ($profileData['image_url'])
                <div class="mt-6 border-t border-slate-100 pt-5">
                    <h2 class="text-sm font-semibold text-slate-800">Payment image / QR code</h2>
                    <img src="{{ $profileData['image_url'] }}" alt="{{ $profileData['payment_name'] }} payment QR code" class="mt-3 h-48 w-48 rounded-xl border border-slate-200 object-contain p-2">
                </div>
            @endif
        </section>
    </div>
@endsection
