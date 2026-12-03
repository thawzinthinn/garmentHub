@extends('layouts.app')

@section('title', __('Marketplace Monitoring'))
@section('description', __('Monitor supplier listings, review progress, and marketplace availability.'))

@section('content')

@php
    $marketplaceMetrics = data_get($platformData, 'metrics', []);
    $listingRows = data_get($platformData, 'rows', collect());
    $reviewSummary = collect(data_get($platformData, 'summary', []));
    $totalReviews = (int) $reviewSummary->sum('value');
    $pendingReviewCount = (int) data_get($reviewSummary->firstWhere('key', 'pending'), 'value', 0);
    $reviewStatuses = collect($listingRows)
        ->map(fn ($row) => (string) data_get($row, 3, 'Unknown'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
    $availabilityStatuses = collect($listingRows)
        ->map(fn ($row) => (string) data_get($row, 4, 'Unknown'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
    $statusTones = [
        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
        'in review' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/10',
        'unavailable' => 'bg-slate-100 text-slate-600 ring-slate-500/10',
    ];
@endphp

<section id="marketplace-monitoring-page" class="space-y-6" aria-labelledby="marketplace-page-heading">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('role.dashboard', ['roleSlug' => $roleSlug]) }}"
                    class="transition hover:text-slate-700">Platform admin</a>
                <span aria-hidden="true">/</span>
                <span class="text-violet-700">Marketplace monitoring</span>
            </nav>
            <h2 id="marketplace-page-heading" class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                Marketplace monitoring
            </h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Keep supplier listings accurate, review submissions, and monitor material availability.
            </p>
        </div>

        <a href="{{ route('role.module', ['roleSlug' => $roleSlug, 'module' => 'reports-activity-logs']) }}"
            class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-violet-200 hover:text-violet-700">
            <x-icon name="activity" class="h-4 w-4" />
            View platform reports
        </a>
    </header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Marketplace overview">
        @foreach ($marketplaceMetrics as $index => $metric)
            @php
                $metricIcons = ['layers', 'users', 'layers', 'clock-3'];
            @endphp
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $metric['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                            {{ number_format((int) $metric['value']) }}
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700 ring-1 ring-violet-100">
                        <x-icon :name="$metricIcons[$index] ?? 'activity'" class="h-5 w-5" />
                    </span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(20rem,0.9fr)]">
        <section aria-labelledby="review-status-heading" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02] sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="review-status-heading" class="text-base font-semibold text-slate-900">Listing review status</h3>
                    <p class="mt-1 text-sm text-slate-500">Review outcomes across all supplier submissions.</p>
                </div>
                <span class="rounded-xl bg-violet-50 p-2.5 text-violet-700">
                    <x-icon name="check-circle" class="h-5 w-5" />
                </span>
            </div>

            @if ($reviewSummary->isNotEmpty())
                <div class="mt-6 space-y-5">
                    @foreach ($reviewSummary as $status)
                        @php
                            $count = (int) $status['value'];
                            $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                            $tone = match (strtolower($status['key'])) {
                                'approved' => 'bg-emerald-500',
                                'rejected' => 'bg-rose-500',
                                'pending' => 'bg-amber-500',
                                default => 'bg-violet-500',
                            };
                        @endphp
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <span class="h-2 w-2 rounded-full {{ $tone }}"></span>
                                    {{ $status['label'] }}
                                </span>
                                <span class="text-sm tabular-nums text-slate-500">
                                    {{ number_format($count) }}
                                    <span class="ml-1 text-xs text-slate-400">{{ number_format($percentage, 0) }}%</span>
                                </span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $tone }}" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-8 text-center">
                    <p class="text-sm font-medium text-slate-700">No listing reviews yet</p>
                    <p class="mt-1 text-sm text-slate-500">Review status totals will appear after suppliers submit listings.</p>
                </div>
            @endif
        </section>

        <aside class="rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 via-white to-white p-5 shadow-sm shadow-slate-900/[0.02] sm:p-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-violet-700 shadow-sm ring-1 ring-violet-100">
                <x-icon name="activity" class="h-5 w-5" />
            </span>
            <h3 class="mt-5 text-base font-semibold text-slate-900">Marketplace health</h3>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Review new submissions promptly and keep availability information current so buyers can make confident sourcing decisions.
            </p>
            <div class="mt-5 flex items-center justify-between rounded-xl border border-white bg-white/80 px-4 py-3">
                <span class="text-sm text-slate-500">Listings awaiting review</span>
                <span class="text-lg font-semibold tabular-nums text-slate-900">
                    {{ number_format($pendingReviewCount) }}
                </span>
            </div>
            <a href="{{ route('role.module', ['roleSlug' => $roleSlug, 'module' => 'platform-supplier-management']) }}"
                class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-violet-700 transition hover:text-violet-800">
                Review supplier directory
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </aside>
    </div>

    <section aria-labelledby="listings-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.02]">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 id="listings-heading" class="text-base font-semibold text-slate-900">Latest material listings</h3>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            {{ number_format(collect($listingRows)->count()) }} recent
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-500">Monitor supplier submissions, prices, and availability.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-[minmax(14rem,1fr)_12rem_12rem]">
                    <label class="relative block">
                        <span class="sr-only">Search marketplace listings</span>
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input id="marketplace-search" type="search" autocomplete="off"
                            placeholder="Search material or supplier..."
                            class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    </label>
                    <label>
                        <span class="sr-only">Filter by review status</span>
                        <select id="marketplace-review-filter"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                            <option value="">All review statuses</option>
                            @foreach ($reviewStatuses as $status)
                                <option value="{{ strtolower($status) }}">{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="sr-only">Filter by availability</span>
                        <select id="marketplace-availability-filter"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                            <option value="">All availability</option>
                            @foreach ($availabilityStatuses as $status)
                                <option value="{{ strtolower($status) }}">{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 sm:px-6">Material</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Supplier</th>
                        <th scope="col" class="px-5 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Unit price</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Review</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Availability</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Listed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($listingRows as $row)
                        @php
                            $materialName = (string) data_get($row, 0, 'Unknown material');
                            $supplierName = (string) data_get($row, 1, 'Unknown supplier');
                            $reviewStatus = (string) data_get($row, 3, 'Unknown');
                            $availabilityStatus = (string) data_get($row, 4, 'Unknown');
                            $reviewTone = $statusTones[strtolower($reviewStatus)] ?? 'bg-slate-100 text-slate-600 ring-slate-500/10';
                            $availabilityTone = $statusTones[strtolower($availabilityStatus)] ?? 'bg-slate-100 text-slate-600 ring-slate-500/10';
                            $listedAt = data_get($row, 5);
                        @endphp
                        <tr class="marketplace-listing-row transition-colors hover:bg-slate-50/70"
                            data-search="{{ strtolower($materialName . ' ' . $supplierName) }}"
                            data-review="{{ strtolower($reviewStatus) }}"
                            data-availability="{{ strtolower($availabilityStatus) }}">
                            <td class="px-5 py-4 sm:px-6">
                                <p class="text-sm font-semibold text-slate-800">{{ $materialName }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $supplierName }}</td>
                            <td class="px-5 py-4 text-right text-sm font-medium tabular-nums text-slate-700">
                                {{ data_get($row, 2, '—') === '—' ? '—' : number_format((float) data_get($row, 2), 2) }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $reviewTone }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ $reviewStatus }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $availabilityTone }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ $availabilityStatus }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-500">
                                {{ $listedAt ? \Illuminate\Support\Carbon::parse($listedAt)->format('M j, Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                    <x-icon name="layers" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-800">No marketplace listings yet</p>
                                <p class="mt-1 text-sm text-slate-500">{{ data_get($platformData, 'empty', 'Supplier material listings will appear here.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="marketplace-empty-filtered" class="hidden border-t border-slate-100 px-6 py-10 text-center">
            <p class="text-sm font-semibold text-slate-800">No matching listings</p>
            <p class="mt-1 text-sm text-slate-500">Try another search term or change the selected filters.</p>
        </div>
        <footer class="flex flex-col gap-1 border-t border-slate-100 px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p id="marketplace-result-count" role="status" aria-live="polite">
                Showing {{ number_format(collect($listingRows)->count()) }} recent listings
            </p>
            <p>Newest submissions first</p>
        </footer>
    </section>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const page = document.getElementById('marketplace-monitoring-page');

        if (!page) return;

        const rows = Array.from(page.querySelectorAll('.marketplace-listing-row'));
        const search = page.querySelector('#marketplace-search');
        const review = page.querySelector('#marketplace-review-filter');
        const availability = page.querySelector('#marketplace-availability-filter');
        const empty = page.querySelector('#marketplace-empty-filtered');
        const resultCount = page.querySelector('#marketplace-result-count');

        function filterListings() {
            const query = search.value.trim().toLowerCase();
            let visible = 0;

            rows.forEach(row => {
                const matchesQuery = row.dataset.search.includes(query);
                const matchesReview = !review.value || row.dataset.review === review.value;
                const matchesAvailability = !availability.value || row.dataset.availability === availability.value;
                const show = matchesQuery && matchesReview && matchesAvailability;

                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            empty.classList.toggle('hidden', visible > 0 || rows.length === 0);
            resultCount.textContent = 'Showing ' + visible.toLocaleString() + ' of ' +
                rows.length.toLocaleString() + ' recent listings';
        }

        search.addEventListener('input', filterListings);
        review.addEventListener('change', filterListings);
        availability.addEventListener('change', filterListings);
    });
</script>

@endsection
