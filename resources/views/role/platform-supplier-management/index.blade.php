@extends('layouts.app')

@section('title', __('Supplier Account Management'))
@section('description', __('Review supplier accounts and marketplace activity across GarmentHub.'))

@section('content')

@php
    $supplierMetrics = data_get($platformData, 'metrics', []);
    $supplierRows = data_get($platformData, 'rows', collect());
    $supplierStatuses = collect($supplierRows)
        ->map(fn ($row) => (string) data_get($row, 4, 'Unknown'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

<section id="supplier-management-page" class="space-y-6" aria-labelledby="supplier-page-heading">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-400">
                <a href="{{ route('role.dashboard', ['roleSlug' => $roleSlug]) }}"
                    class="transition hover:text-slate-700">Platform admin</a>
                <span aria-hidden="true">/</span>
                <span class="text-violet-700">Supplier accounts</span>
            </nav>
            <h2 id="supplier-page-heading" class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                Supplier account management
            </h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Review supplier profiles, contact information, marketplace listings, and account status.
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Platform directory
        </div>
    </header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Supplier account summary">
        @foreach ($supplierMetrics as $metric)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $metric['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                            {{ number_format((int) $metric['value']) }}
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700 ring-1 ring-violet-100">
                        @if (str_contains(strtolower($metric['label']), 'listing'))
                            <x-icon name="layers" class="h-5 w-5" />
                        @elseif (str_contains(strtolower($metric['label']), 'month'))
                            <x-icon name="activity" class="h-5 w-5" />
                        @else
                            <x-icon name="users" class="h-5 w-5" />
                        @endif
                    </span>
                </div>
            </article>
        @endforeach
    </div>

    <section aria-labelledby="supplier-directory-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.02]">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 id="supplier-directory-heading" class="text-base font-semibold text-slate-900">
                            Supplier directory
                        </h3>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            {{ number_format(collect($supplierRows)->count()) }} recent
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-500">
                        The latest supplier profiles and their marketplace activity.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-[minmax(14rem,1fr)_12rem_auto]">
                    <label class="relative block">
                        <span class="sr-only">Search supplier accounts</span>
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input id="supplier-search" type="search" autocomplete="off"
                            placeholder="Search supplier, code, email..."
                            class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    </label>

                    <label>
                        <span class="sr-only">Filter by account status</span>
                        <select id="supplier-status-filter"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                            <option value="">All statuses</option>
                            @foreach ($supplierStatuses as $status)
                                <option value="{{ strtolower($status) }}">{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>

                    <button id="supplier-clear-filters" type="button"
                        class="rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        Clear filters
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 sm:px-6">Supplier</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Account email</th>
                        <th scope="col" class="px-5 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Listings</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Joined</th>
                    </tr>
                </thead>
                <tbody id="supplier-table-body" class="divide-y divide-slate-100">
                    @forelse ($supplierRows as $row)
                        @php
                            $supplierName = (string) data_get($row, 0, 'Unnamed supplier');
                            $supplierCode = (string) data_get($row, 1, '—');
                            $supplierEmail = (string) data_get($row, 2, '—');
                            $listingCount = (int) data_get($row, 3, 0);
                            $supplierStatus = (string) data_get($row, 4, 'Unknown');
                            $joinedAt = data_get($row, 5);
                            $statusTone = match (strtolower($supplierStatus)) {
                                'active', 'approved', 'verified' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                                'inactive', 'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
                                'suspended', 'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/10',
                                default => 'bg-slate-100 text-slate-600 ring-slate-500/10',
                            };
                            $supplierInitials = \Illuminate\Support\Str::of($supplierName)
                                ->squish()
                                ->explode(' ')
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr class="supplier-row transition-colors hover:bg-slate-50/70"
                            data-search="{{ strtolower($supplierName . ' ' . $supplierCode . ' ' . $supplierEmail . ' ' . $supplierStatus) }}"
                            data-status="{{ strtolower($supplierStatus) }}">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-xs font-bold text-violet-700 ring-1 ring-violet-100">
                                        {{ $supplierInitials ?: 'SP' }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ $supplierName }}</p>
                                        <p class="mt-0.5 text-xs text-slate-400">{{ $supplierCode ?: 'No supplier code' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                @if ($supplierEmail !== '—')
                                    <a href="mailto:{{ $supplierEmail }}" class="transition hover:text-violet-700">{{ $supplierEmail }}</a>
                                @else
                                    <span class="text-slate-400">Not provided</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right text-sm font-medium tabular-nums text-slate-700">
                                {{ number_format($listingCount) }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusTone }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ $supplierStatus ?: 'Unknown' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-500">
                                {{ $joinedAt ? \Illuminate\Support\Carbon::parse($joinedAt)->format('M j, Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                    <x-icon name="users" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-800">No supplier accounts yet</p>
                                <p class="mt-1 text-sm text-slate-500">{{ data_get($platformData, 'empty', 'Supplier profiles will appear here when they are created.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="supplier-empty-filtered" class="hidden border-t border-slate-100 px-6 py-10 text-center">
            <p class="text-sm font-semibold text-slate-800">No matching suppliers</p>
            <p class="mt-1 text-sm text-slate-500">Try another search term or choose a different status.</p>
        </div>

        <footer class="flex flex-col gap-1 border-t border-slate-100 px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p id="supplier-result-count" role="status" aria-live="polite">
                Showing {{ number_format(collect($supplierRows)->count()) }} recent supplier accounts
            </p>
            <p>Newest accounts first</p>
        </footer>
    </section>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const page = document.getElementById('supplier-management-page');

        if (!page) return;

        const rows = Array.from(page.querySelectorAll('.supplier-row'));
        const search = page.querySelector('#supplier-search');
        const status = page.querySelector('#supplier-status-filter');
        const clear = page.querySelector('#supplier-clear-filters');
        const empty = page.querySelector('#supplier-empty-filtered');
        const resultCount = page.querySelector('#supplier-result-count');

        function filterSuppliers() {
            const query = search.value.trim().toLowerCase();
            const selectedStatus = status.value;
            let visible = 0;

            rows.forEach(row => {
                const matchesQuery = row.dataset.search.includes(query);
                const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
                const show = matchesQuery && matchesStatus;

                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            empty.classList.toggle('hidden', visible > 0 || rows.length === 0);
            resultCount.textContent = 'Showing ' + visible.toLocaleString() + ' of ' +
                rows.length.toLocaleString() + ' recent supplier accounts';
        }

        search.addEventListener('input', filterSuppliers);
        status.addEventListener('change', filterSuppliers);
        clear.addEventListener('click', function() {
            search.value = '';
            status.value = '';
            filterSuppliers();
            search.focus();
        });
    });
</script>
@endsection
