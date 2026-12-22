@extends('layouts.app')

@section('title', 'Damaged Material Reports')
@section('hidePageHeading', 'true')

@section('content')
    <div class="min-h-[calc(100vh-4.5rem)] space-y-6 bg-[#f1f2f4]">
        <header>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Damaged Material Reports</h1>
            <p class="mt-1 text-sm text-slate-600">Review owner-approved damage reports and record replacement shipments.</p>
        </header>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        @forelse ($reports as $report)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-slate-900">{{ $report['rfq_number'] }}</h2>
                            <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">{{ number_format(collect($report['lines'])->sum('rejected_quantity'), 3) }} damaged/rejected</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-600">Business: {{ $report['business_name'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">Request received {{ \Illuminate\Support\Carbon::parse($report['requested_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                        @foreach ($report['deliveries'] as $delivery)
                            @if ($delivery['status'] === 'ready_to_transfer')
                                <form method="POST" action="{{ route('role.damage-reports.deliveries.transfer', ['roleSlug' => $roleSlug, 'delivery' => $delivery['id']]) }}">
                                    @csrf
                                    <button type="submit" title="{{ $delivery['reference'] }}" aria-label="Mark {{ $delivery['reference'] }} transferred"
                                        class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Mark transferred</button>
                                </form>
                            @endif
                        @endforeach
                        <a href="{{ route('role.damage-reports.show', ['roleSlug' => $roleSlug, 'receipt' => $report['id']]) }}" class="inline-flex w-fit rounded-lg bg-gradient-to-b from-[#005BFF] to-[#004FE0] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#004FE0] hover:to-[#003FB8]">Review report</a>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach ($report['lines'] as $line)
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                            <span class="font-medium text-slate-800">{{ $line['name'] }}</span>
                            <span class="text-slate-600">{{ number_format($line['rejected_quantity'], 3) }} {{ $line['unit'] }} requested · {{ number_format($line['remaining_quantity'], 3) }} remaining</span>
                        </div>
                    @endforeach
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                <h2 class="font-semibold text-slate-900">No damage reports to review</h2>
                <p class="mt-1 text-sm text-slate-500">Business owner requests will appear here after they review an employee's report.</p>
            </div>
        @endforelse
    </div>
@endsection
