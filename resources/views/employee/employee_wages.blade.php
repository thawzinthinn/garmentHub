@extends('layouts.app')

@section('title', __('My wages'))
@section('description', __('Review wage entries recorded by your business owner.'))

@section('content')
    @php($wages = $wages ?? [])
    @php($pendingWages = collect($wages)->whereNull('accepted_at'))
    @php($acceptedTotal = collect($wages)->whereNotNull('accepted_at')->sum('amount'))

    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('My wages') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Wage entries recorded for you by your business owner.') }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm text-slate-500">{{ __('Total entries') }}</p>
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <x-icon name="clipboard-list" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-2 text-xl font-bold text-slate-900">{{ count($wages) }}</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm text-amber-800">{{ __('Waiting for your acceptance') }}</p>
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                        <x-icon name="clock-3" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-2 text-xl font-bold text-amber-900">{{ $pendingWages->count() }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm text-emerald-800">{{ __('Accepted wages') }}</p>
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <x-icon name="wallet" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-2 text-xl font-bold text-emerald-900">{{ number_format((float) $acceptedTotal, 2) }}</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="font-bold text-slate-900">{{ __('Wage history') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">{{ __('Date') }}</th>
                            <th class="px-5 py-3">{{ __('Business owner') }}</th>
                            <th class="px-5 py-3">{{ __('Notes') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('Amount') }}</th>
                            <th class="px-5 py-3">{{ __('Status') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($wages as $wage)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($wage['date'])->format('d M Y') }}</td>
                                <td class="px-5 py-4 font-medium text-slate-800">{{ $wage['business_owner'] ?: __('Business owner') }}</td>
                                <td class="max-w-sm px-5 py-4 text-slate-500">{{ $wage['notes'] ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-slate-900">{{ number_format($wage['amount'], 2) }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($wage['accepted_at'])
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ __('Accepted') }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ __('Needs acceptance') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                    @unless ($wage['accepted_at'])
                                        <form method="POST" action="{{ route('role.employee-wages.accept', ['roleSlug' => request()->route('roleSlug'), 'entry' => $wage['id']]) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-blue-700 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">{{ __('Accept') }}</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">{{ \Illuminate\Support\Carbon::parse($wage['accepted_at'])->format('d M Y') }}</span>
                                    @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center text-slate-500">{{ __('No wage entries have been recorded for you yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
