@extends('layouts.app')

@section('title', 'Supplier Payment Profile')
@section('hidePageHeading', 'true')

@section('content')
    <div class="min-h-[calc(100vh-4.5rem)] space-y-6 bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
      <div class="space-y-6">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Payment accounts</h1>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Manage the accounts buyers can choose when paying for an accepted quotation.</p>
            </div>
            <a href="{{ route('supplier.payment_profiles.create', ['roleSlug' => $roleSlug]) }}" style="background-color: #005BFF; color: #ffffff;" class="rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#004FE0]">+ Add payment account</a>
        </header>

        @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-blue-50/50 px-5 py-5 sm:px-6">
                <h2 class="text-base font-semibold text-slate-900">Saved Payment Accounts</h2>
                <p class="mt-1 text-sm text-slate-500">Each quotation can include the payment accounts you choose.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th class="px-5 py-3.5">Payment name</th>
                            <th class="px-5 py-3.5">Account holder</th>
                            <th class="px-5 py-3.5">Account number</th>
                            <th class="px-5 py-3.5">Image</th>
                            <th class="px-5 py-3.5">Last updated</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($profiles as $savedProfile)
                            <tr class="hover:bg-blue-50/40">
                                <td class="px-5 py-4 text-sm font-semibold text-slate-900">{{ data_get($savedProfile, 'details.payment_name') ?: ($savedProfile->methods[0] ?? 'Payment account') }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ data_get($savedProfile, 'details.account_holder_name') ?: '—' }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ data_get($savedProfile, 'details.account_number') ?: '—' }}</td>
                                <td class="px-5 py-4">
                                    @if (data_get($savedProfile, 'details.qr_file'))
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Uploaded</span>
                                    @else
                                        <span class="text-sm text-slate-400">No image</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $savedProfile->updated_at?->format('d M Y') ?? '—' }}</td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('supplier.payment_profiles.show', ['roleSlug' => $roleSlug, 'profile' => $savedProfile->id]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700">View</a>
                                        <a href="{{ route('supplier.payment_profiles.edit', ['roleSlug' => $roleSlug, 'profile' => $savedProfile->id]) }}" style="background-color: #005BFF; color: #ffffff;" class="rounded-lg px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#004FE0]">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-slate-900">No payment accounts yet</p>
                                    <p class="mt-1 text-sm text-slate-500">Add an account buyers can select when paying you.</p>
                                    <a href="{{ route('supplier.payment_profiles.create', ['roleSlug' => $roleSlug]) }}" style="background-color: #005BFF; color: #ffffff;" class="mt-4 inline-flex rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#004FE0]">Add payment account</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
      </div>
    </div>
@endsection
