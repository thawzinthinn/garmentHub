@extends('layouts.app')

@section('title', __('Reports & Analytics'))
@section('description', __('Track platform growth and monthly platform activity.'))

@section('content')

@php
    $reportMetrics = data_get($platformData, 'metrics', []);
    $monthlyActivity = collect(data_get($platformData, 'monthly_activity', []));
    $maxMonthlyActivity = max(1, (int) $monthlyActivity->max('total'));
    $reportFilters = $filters ?? ['period' => '6m', 'from' => now()->subMonths(5)->startOfMonth()->format('Y-m-d'), 'to' => now()->format('Y-m-d')];
    $periodTotal = (int) data_get($platformData, 'period_total', 0);
    $rangeLabel = \Illuminate\Support\Carbon::parse($reportFilters['from'])->format('M j, Y') . ' – ' . \Illuminate\Support\Carbon::parse($reportFilters['to'])->format('M j, Y');
    $activitySeries = [
        ['key' => 'businesses', 'label' => 'Businesses', 'color' => 'bg-violet-500'],
        ['key' => 'suppliers', 'label' => 'Suppliers', 'color' => 'bg-blue-500'],
        ['key' => 'listings', 'label' => 'Listings', 'color' => 'bg-emerald-500'],
    ];
@endphp

<section id="platform-reports-page" class="space-y-6" aria-labelledby="reports-page-heading">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('role.dashboard', ['roleSlug' => $roleSlug]) }}"
                    class="transition hover:text-slate-700">Platform admin</a>
                <span aria-hidden="true">/</span>
                <span class="text-violet-700">Reports &amp; analytics</span>
            </nav>
            <h2 id="reports-page-heading" class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                Reports &amp; analytics
            </h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                A clear view of platform growth and monthly account activity.
            </p>
        </div>

        <a href="{{ route('role.marketplace-monitoring.index', ['roleSlug' => $roleSlug]) }}"
            class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-violet-200 hover:text-violet-700">
            <x-icon name="layers" class="h-4 w-4" />
            Marketplace monitoring
        </a>
    </header>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]" aria-label="Report filters">
        <form id="report-filter-form" method="GET" action="{{ route('role.reports-activity-logs.index', ['roleSlug' => $roleSlug]) }}"
            class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div class="grid flex-1 gap-3 sm:grid-cols-2 xl:max-w-3xl xl:grid-cols-4">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">Reporting period</span>
                    <select id="report-period" name="period" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                        @foreach (['30d' => 'Last 30 days', '90d' => 'Last 90 days', '6m' => 'Last 6 months', '12m' => 'Last 12 months', 'custom' => 'Custom range'] as $value => $label)
                            <option value="{{ $value }}" @selected($reportFilters['period'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label id="report-from-wrap" class="{{ $reportFilters['period'] === 'custom' ? '' : 'hidden' }}">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">From</span>
                    <input type="date" name="from" value="{{ $reportFilters['from'] }}" max="{{ now()->toDateString() }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                </label>
                <label id="report-to-wrap" class="{{ $reportFilters['period'] === 'custom' ? '' : 'hidden' }}">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">To</span>
                    <input type="date" name="to" value="{{ $reportFilters['to'] }}" max="{{ now()->toDateString() }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-800">Apply</button>
                    <a href="{{ route('role.reports-activity-logs.index', ['roleSlug' => $roleSlug]) }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                </div>
            </div>
            <a href="{{ route('role.reports-activity-logs.export', ['roleSlug' => $roleSlug] + request()->query()) }}"
                class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-violet-200 hover:text-violet-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3" /></svg>
                Export CSV
            </a>
        </form>
        @if ($errors->any())
            <p class="mt-3 text-sm font-medium text-rose-600">{{ $errors->first() }}</p>
        @endif
        <p class="mt-3 text-xs text-slate-400">Custom ranges can span up to 24 months. Changes are applied to the cards, chart, table, and export.</p>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Platform report totals">
        @foreach ($reportMetrics as $index => $metric)
            @php
                $reportIcons = ['layers', 'users', 'layers'];
                $reportTones = [
                    'bg-violet-50 text-violet-700 ring-violet-100',
                    'bg-blue-50 text-blue-700 ring-blue-100',
                    'bg-emerald-50 text-emerald-700 ring-emerald-100',
                ];
            @endphp
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $metric['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                            {{ number_format((int) $metric['in_period']) }}
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $reportTones[$index] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                        <x-icon :name="$reportIcons[$index] ?? 'activity'" class="h-5 w-5" />
                    </span>
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500">All-time <strong class="font-semibold text-slate-700">{{ number_format((int) $metric['all_time']) }}</strong></span>
                    @if ($metric['change_pct'] !== null)
                        <span class="font-semibold {{ $metric['change_pct'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                            {{ $metric['change_pct'] > 0 ? '+' : '' }}{{ number_format((float) $metric['change_pct'], 1) }}% vs prior period
                        </span>
                    @elseif ($metric['in_period'] > 0)
                        <span class="font-semibold text-emerald-700">New activity</span>
                    @else
                        <span class="text-slate-400">No prior activity</span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    <section aria-labelledby="activity-trend-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.02]">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
            <div>
                <h3 id="activity-trend-heading" class="text-base font-semibold text-slate-900">Platform activity</h3>
                <p class="mt-1 text-sm text-slate-500">Monthly records created across key platform workflows during the selected range.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                <x-icon name="clock-3" class="h-3.5 w-3.5" />
                {{ $rangeLabel }} · {{ number_format($periodTotal) }} new records
            </span>
        </div>

        <div class="px-5 py-6 sm:px-6">
            <div class="flex flex-wrap gap-x-4 gap-y-2" aria-label="Chart legend">
                @foreach ($activitySeries as $series)
                    <span class="inline-flex items-center gap-2 text-xs text-slate-500">
                        <span class="h-2.5 w-2.5 rounded-sm {{ $series['color'] }}"></span>
                        {{ $series['label'] }}
                    </span>
                @endforeach
            </div>

            <div class="mt-6 overflow-x-auto pb-2">
            <div class="grid gap-3 sm:gap-5" style="grid-template-columns: repeat({{ max(1, $monthlyActivity->count()) }}, minmax(3rem, 1fr)); min-width: {{ max(100, $monthlyActivity->count() * 60) }}px" role="img" aria-label="Stacked column chart of records created by month">
                @foreach ($monthlyActivity as $month)
                    <div class="flex min-w-0 flex-col items-center">
                        <span class="mb-2 text-xs font-medium tabular-nums text-slate-500">{{ number_format((int) $month['total']) }}</span>
                        <div class="flex h-36 w-full max-w-12 flex-col-reverse overflow-hidden rounded-t-md bg-slate-100">
                            @foreach ($activitySeries as $series)
                                @php
                                    $segmentValue = (int) $month[$series['key']];
                                    $segmentHeight = ($segmentValue / $maxMonthlyActivity) * 100;
                                @endphp
                                @if ($segmentValue > 0)
                                    <span class="block w-full {{ $series['color'] }}" style="height: {{ $segmentHeight }}%"
                                        title="{{ $series['label'] }}: {{ number_format($segmentValue) }}"></span>
                                @endif
                            @endforeach
                        </div>
                        <span class="mt-2 text-xs font-medium text-slate-600">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
            </div>
            <p class="mt-4 text-xs text-slate-400">Counts are based on records created during each calendar month.</p>
        </div>

        <div class="overflow-x-auto border-t border-slate-100">
            <table class="w-full min-w-[650px] text-left">
                <caption class="sr-only">Monthly platform activity by record type</caption>
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 sm:px-6">Month</th>
                        @foreach ($activitySeries as $series)
                            <th scope="col" class="px-4 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $series['label'] }}</th>
                        @endforeach
                        <th scope="col" class="px-4 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($monthlyActivity as $month)
                        <tr>
                            <th scope="row" class="px-5 py-3.5 text-sm font-medium text-slate-700 sm:px-6">{{ $month['label'] }}</th>
                            @foreach ($activitySeries as $series)
                                <td class="px-4 py-3.5 text-right text-sm tabular-nums text-slate-600">
                                    {{ number_format((int) $month[$series['key']]) }}
                                </td>
                            @endforeach
                            <td class="px-4 py-3.5 text-right text-sm font-semibold tabular-nums text-slate-800">{{ number_format((int) $month['total']) }}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-slate-50">
                        <th scope="row" class="px-5 py-3.5 text-sm font-bold text-slate-800 sm:px-6">Range total</th>
                        @foreach ($activitySeries as $series)
                            <td class="px-4 py-3.5 text-right text-sm font-bold tabular-nums text-slate-800">{{ number_format((int) $reportMetrics[$loop->index]['in_period']) }}</td>
                        @endforeach
                        <td class="px-4 py-3.5 text-right text-sm font-bold tabular-nums text-violet-700">{{ number_format($periodTotal) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const period = document.getElementById('report-period');
        const fromWrap = document.getElementById('report-from-wrap');
        const toWrap = document.getElementById('report-to-wrap');
        const fromInput = fromWrap.querySelector('input');
        const toInput = toWrap.querySelector('input');

        function updateCustomRange() {
            const custom = period.value === 'custom';
            fromWrap.classList.toggle('hidden', !custom);
            toWrap.classList.toggle('hidden', !custom);
            fromInput.required = custom;
            toInput.required = custom;
        }

        period.addEventListener('change', updateCustomRange);
        updateCustomRange();
    });
</script>
@endsection
