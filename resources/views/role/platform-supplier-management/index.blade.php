@extends('layouts.app')

@section('title', __('Supplier Account Management'))
@section('description', __('Review supplier accounts and marketplace activity across GarmentHub.'))
@section('hidePageHeading', 'true')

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
                <span class="text-blue-700">Supplier accounts</span>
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
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700 ring-1 ring-blue-100">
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
                            class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    </label>

                    <label>
                        <span class="sr-only">Filter by account status</span>
                        <select id="supplier-status-filter"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                        <th scope="col" class="px-5 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Details</th>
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
                            $supplierPhone = (string) (data_get($row, 6) ?: 'Not provided');
                            $supplierDescription = (string) (data_get($row, 7) ?: 'No description provided.');
                            $supplierId = (int) data_get($row, 8, 0);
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
                            data-status="{{ strtolower($supplierStatus) }}"
                            data-name="{{ $supplierName }}" data-code="{{ $supplierCode }}"
                            data-email="{{ $supplierEmail }}" data-phone="{{ $supplierPhone }}"
                            data-listings="{{ $listingCount }}" data-status-label="{{ $supplierStatus }}"
                            data-joined="{{ $joinedAt ? \Illuminate\Support\Carbon::parse($joinedAt)->format('M j, Y') : 'Not available' }}"
                            data-description="{{ $supplierDescription }}" data-supplier-id="{{ $supplierId }}"
                            data-status-url="{{ route('role.suppliers.status.update', ['roleSlug' => $roleSlug, 'supplier' => $supplierId]) }}">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xs font-bold text-blue-700 ring-1 ring-blue-100">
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
                                    <a href="mailto:{{ $supplierEmail }}" class="transition hover:text-blue-700">{{ $supplierEmail }}</a>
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
                            <td class="px-5 py-4 text-right">
                                <button type="button" class="neutral-action supplier-view-details rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700" aria-label="View details for {{ $supplierName }}">
                                    View details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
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

<div id="supplier-detail-overlay" class="fixed inset-0 z-[70] hidden bg-slate-900/40 backdrop-blur-[2px]"></div>
<aside id="supplier-detail-drawer" role="dialog" aria-modal="true" aria-labelledby="supplier-detail-name"
    class="fixed inset-y-0 right-0 z-[80] flex w-full max-w-lg translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">
    <header class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
        <div>
            <h2 class="text-base font-bold text-slate-900">Supplier details</h2>
            <p class="mt-1 text-xs text-slate-500">Supplier account and marketplace information.</p>
        </div>
        <button id="supplier-detail-close" type="button" aria-label="Close supplier details" class="neutral-action rounded-lg bg-transparent p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m18 6-12 12M6 6l12 12" /></svg>
        </button>
    </header>
    <div class="flex-1 overflow-y-auto p-6">
        <div class="flex items-center gap-4">
            <span id="supplier-detail-initials" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-lg font-bold text-blue-700 ring-1 ring-blue-100">SP</span>
            <div class="min-w-0">
                <h3 id="supplier-detail-name" class="text-lg font-bold text-slate-900">Supplier</h3>
                <p id="supplier-detail-code" class="mt-1 text-xs text-slate-400"></p>
                <span id="supplier-detail-status" class="mt-2 inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600"></span>
            </div>
        </div>
        <div class="mt-7">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Account information</h4>
            <div class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                <div class="flex justify-between gap-4 p-4"><span class="text-xs text-slate-500">Account email</span><span id="supplier-detail-email" class="break-all text-right text-xs font-semibold text-slate-800"></span></div>
                <div class="flex justify-between gap-4 p-4"><span class="text-xs text-slate-500">Phone</span><span id="supplier-detail-phone" class="text-right text-xs font-semibold text-slate-800"></span></div>
                <div class="flex justify-between gap-4 p-4"><span class="text-xs text-slate-500">Material listings</span><span id="supplier-detail-listings" class="text-right text-xs font-semibold text-slate-800"></span></div>
                <div class="flex justify-between gap-4 p-4"><span class="text-xs text-slate-500">Joined</span><span id="supplier-detail-joined" class="text-right text-xs font-semibold text-slate-800"></span></div>
            </div>
        </div>
        <div class="mt-7">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Supplier description</h4>
            <p id="supplier-detail-description" class="mt-3 whitespace-pre-line rounded-xl border border-slate-200 p-4 text-sm leading-6 text-slate-600"></p>
        </div>
        <div class="mt-7 rounded-xl bg-slate-50 p-4">
            <p class="text-xs font-semibold text-slate-700">Account management</p>
            <p class="mt-1 text-xs leading-5 text-slate-500">Suspend this supplier to restrict supplier account activity, or reactivate a suspended account.</p>
        </div>
    </div>
    <footer class="border-t border-slate-100 bg-white p-5">
        <div class="flex gap-3">
            <button id="supplier-detail-close-bottom" type="button" class="neutral-action flex-1 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Close</button>
            <button id="supplier-detail-status-action" type="button" class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition">Suspend account</button>
        </div>
    </footer>
</aside>

<form id="supplier-status-form" method="POST" class="hidden">
    @csrf
    <input id="supplier-status-value" type="hidden" name="status" value="">
    <button type="submit" tabindex="-1" aria-hidden="true"></button>
</form>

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
        const detailDrawer = document.getElementById('supplier-detail-drawer');
        const detailOverlay = document.getElementById('supplier-detail-overlay');
        const statusAction = document.getElementById('supplier-detail-status-action');
        let currentSupplierRow = null;

        function closeSupplierDetails() {
            detailDrawer.classList.add('translate-x-full');
            detailOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            currentSupplierRow = null;
        }

        page.querySelectorAll('.supplier-view-details').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('.supplier-row');
                currentSupplierRow = row;
                const name = row.dataset.name;
                document.getElementById('supplier-detail-name').textContent = name;
                document.getElementById('supplier-detail-initials').textContent = name
                    .trim().split(/\s+/).filter(Boolean).slice(0, 2).map(part => part[0]).join('').toUpperCase() || 'SP';
                document.getElementById('supplier-detail-code').textContent = row.dataset.code || 'No supplier code';
                document.getElementById('supplier-detail-status').textContent = row.dataset.statusLabel || 'Unknown';
                document.getElementById('supplier-detail-email').textContent = row.dataset.email || 'Not provided';
                document.getElementById('supplier-detail-phone').textContent = row.dataset.phone || 'Not provided';
                document.getElementById('supplier-detail-listings').textContent = Number(row.dataset.listings || 0).toLocaleString();
                document.getElementById('supplier-detail-joined').textContent = row.dataset.joined || 'Not available';
                document.getElementById('supplier-detail-description').textContent = row.dataset.description || 'No description provided.';
                const normalizedStatus = (row.dataset.statusLabel || '').toLowerCase();
                statusAction.disabled = !['active', 'suspended'].includes(normalizedStatus);
                statusAction.textContent = normalizedStatus === 'active' ? 'Suspend account' :
                    normalizedStatus === 'suspended' ? 'Reactivate account' : 'Status unavailable';
                statusAction.className = normalizedStatus === 'active' ?
                    'flex-1 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700' :
                    normalizedStatus === 'suspended' ?
                        'flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700' :
                        'flex-1 rounded-lg bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-400';
                detailOverlay.classList.remove('hidden');
                requestAnimationFrame(() => detailDrawer.classList.remove('translate-x-full'));
                document.body.classList.add('overflow-hidden');
            });
        });

        document.getElementById('supplier-detail-close').addEventListener('click', closeSupplierDetails);
        document.getElementById('supplier-detail-close-bottom').addEventListener('click', closeSupplierDetails);
        detailOverlay.addEventListener('click', closeSupplierDetails);
        statusAction.addEventListener('click', function() {
            if (!currentSupplierRow || this.disabled) return;

            const currentStatus = (currentSupplierRow.dataset.statusLabel || '').toLowerCase();
            const nextStatus = currentStatus === 'active' ? 'suspended' : 'active';
            const actionLabel = nextStatus === 'suspended' ? 'suspend' : 'reactivate';
            if (!window.confirm('Are you sure you want to ' + actionLabel + ' ' + currentSupplierRow.dataset.name + '?')) return;

            const form = document.getElementById('supplier-status-form');
            form.action = currentSupplierRow.dataset.statusUrl;
            document.getElementById('supplier-status-value').value = nextStatus;
            form.requestSubmit();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeSupplierDetails();
        });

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
