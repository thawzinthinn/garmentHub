@extends('layouts.app')

@section('title', __('Marketplace Monitoring'))
@section('description', __('Monitor supplier listings and marketplace activity.'))
@section('hidePageHeading', 'true')

@section('content')
    @php
        $marketplaceMetrics = data_get($platformData, 'metrics', []);
        $listingRows = collect(data_get($platformData, 'rows', []));
        $statusTones = [
            'published' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
            'hidden' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
            'removed' => 'bg-rose-50 text-rose-700 ring-rose-600/10',
            'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/10',
            'available' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
            'unavailable' => 'bg-slate-100 text-slate-600 ring-slate-500/10',
        ];

        $postedCount = (int) data_get($platformData, 'posted_listings_count', 0);
        $hiddenCount = $listingRows
            ->filter(fn($row) => strtolower((string) data_get($row, 3, '')) === 'hidden')
            ->count();
        $removedCount = $listingRows
            ->filter(fn($row) => strtolower((string) data_get($row, 3, '')) === 'removed')
            ->count();

        $listingStatuses = $listingRows
            ->map(fn($row) => (string) data_get($row, 3, 'Unknown'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $availabilityStatuses = $listingRows
            ->map(fn($row) => (string) data_get($row, 4, 'Unknown'))
            ->filter()
            ->unique()
            ->sort()
            ->values();
    @endphp

    <section id="marketplace-monitoring-page" class="space-y-6">

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page heading --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-400">
                    <a href="{{ route('role.dashboard', ['roleSlug' => $roleSlug]) }}"
                        class="transition hover:text-slate-700">Platform admin</a>
                    <span>/</span>
                    <span class="text-blue-700">Marketplace monitoring</span>
                </nav>

                <h2 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    Marketplace monitoring
                </h2>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Monitor all supplier material listings, identify listing owners, and take action when platform rules are
                    violated.
                </p>
            </div>

            <a href="{{ route('role.reports-activity-logs.index', ['roleSlug' => $roleSlug]) }}"
                class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-200 hover:text-blue-700">
                <x-icon name="activity" class="h-4 w-4" />
                View platform reports
            </a>
        </header>

        {{-- Marketplace metrics --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Listings</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">
                    {{ number_format($listingRows->count()) }}
                </p>
            </article>

            <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                <p class="text-sm font-medium text-emerald-700">Posted Listings</p>
                <p class="mt-3 text-3xl font-semibold text-emerald-800">
                    {{ number_format($postedCount) }}
                </p>
            </article>

            <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <p class="text-sm font-medium text-amber-700">Hidden Listings</p>
                <p class="mt-3 text-3xl font-semibold text-amber-800">
                    {{ number_format($hiddenCount) }}
                </p>
            </article>

            <article class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
                <p class="text-sm font-medium text-rose-700">Removed Listings</p>
                <p class="mt-3 text-3xl font-semibold text-rose-800">
                    {{ number_format($removedCount) }}
                </p>
            </article>
        </div>

        {{-- Admin guidance --}}
        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-700">
                    <x-icon name="shield-check" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="font-semibold text-blue-950">Marketplace moderation</h3>
                    <p class="mt-1 text-sm leading-6 text-blue-800">
                        Suppliers can publish listings immediately. Admins monitor published listings and may hide or remove
                        content that violates marketplace rules. Normal listings do not require pre-approval.
                    </p>
                </div>
            </div>
        </div>

        {{-- Listings table --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">All Material Listings</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            View supplier accounts and manage marketplace content.
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-[minmax(14rem,1fr)_12rem_12rem]">
                        <label class="relative block">
                            <span class="sr-only">Search listings</span>
                            <x-icon name="search"
                                class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input id="admin-listing-search" type="search" autocomplete="off"
                                placeholder="Search material or supplier..."
                                class="w-full rounded-lg border border-slate-200 py-2.5 pl-9 pr-3 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        </label>

                        <label>
                            <span class="sr-only">Filter listing status</span>
                            <select id="admin-listing-status"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                                <option value="">All listing statuses</option>
                                @foreach ($listingStatuses as $status)
                                    <option value="{{ strtolower($status) }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            <span class="sr-only">Filter availability</span>
                            <select id="admin-listing-availability"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                <table class="w-full min-w-[1050px] text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Material
                            </th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Supplier
                                Account</th>
                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Unit Price</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Listing
                                Status</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Availability
                            </th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Listed</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($listingRows as $row)
                            @php
                                $materialName = (string) data_get($row, 0, 'Unknown material');
                                $supplierName = (string) data_get($row, 1, 'Unknown supplier');
                                $price = data_get($row, 2, '—');
                                $listingStatus = (string) data_get($row, 3, 'Unknown');
                                $availability = (string) data_get($row, 4, 'Unknown');
                                $listedAt = data_get($row, 5);
                                $listingId = (int) data_get($row, 6, 0);
                                $removalReason = (string) (data_get($row, 7) ?? '');
                                $photoPath = data_get($row, 8);
                                $photoUrl = $photoPath ? asset('storage/' . $photoPath) : null;
                                $isPosted = strtolower($listingStatus) === 'pending';

                                $listingTone = $isPosted
                                    ? $statusTones['published']
                                    : ($statusTones[strtolower($listingStatus)] ??
                                        'bg-slate-100 text-slate-600 ring-slate-500/10');
                                $availabilityTone =
                                    $statusTones[strtolower($availability)] ??
                                    'bg-slate-100 text-slate-600 ring-slate-500/10';
                            @endphp

                            <tr class="admin-listing-row transition-colors hover:bg-slate-50"
                                data-search="{{ strtolower($materialName . ' ' . $supplierName) }}"
                                data-status="{{ strtolower($listingStatus) }}"
                                data-availability="{{ strtolower($availability) }}" data-material="{{ e($materialName) }}"
                                data-supplier="{{ e($supplierName) }}" data-price="{{ e($price) }}"
                                data-listed="{{ e($listedAt ?? '') }}" data-listing-id="{{ $listingId }}"
                                data-photo-url="{{ $photoUrl ?? '' }}"
                                data-removal-reason="{{ $removalReason }}"
                                data-remove-url="{{ route('role.marketplace-monitoring.listings.remove', ['roleSlug' => $roleSlug, 'listing' => $listingId]) }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="relative flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-100 text-slate-400">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.7" />
                                                <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.7" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="m21 15-5-5L5 21" />
                                            </svg>
                                            @if ($photoUrl)
                                                <img src="{{ $photoUrl }}" alt="Photo of {{ $materialName }}"
                                                    class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                                            @endif
                                        </div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $materialName }}</p>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-slate-700">{{ $supplierName }}</p>
                                    <p class="mt-1 text-xs text-slate-400">Supplier account</p>
                                </td>

                                <td class="px-5 py-4 text-right text-sm font-medium tabular-nums text-slate-700">
                                    {{ $price === null ? '—' : 'MMK ' . number_format((float) $price, 2) }}
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $listingTone }}">
                                        {{ $isPosted ? 'Posted' : $listingStatus }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $availabilityTone }}">
                                        {{ $availability }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-500">
                                    {{ $listedAt ? \Illuminate\Support\Carbon::parse($listedAt)->format('M j, Y') : '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <button type="button"
                                        class="neutral-action admin-view-listing font-semibold text-blue-700 hover:text-blue-900">
                                        View details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-14 text-center">
                                    <span
                                        class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <x-icon name="layers" class="h-5 w-5" />
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-slate-800">No marketplace listings yet</p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Supplier material listings will appear here.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="admin-listing-no-results" class="hidden border-t border-slate-100 px-6 py-10 text-center">
                <p class="text-sm font-semibold text-slate-800">No matching listings</p>
                <p class="mt-1 text-sm text-slate-500">Try another search or change the selected filters.</p>
            </div>

            <footer class="border-t border-slate-100 px-5 py-4 text-xs text-slate-500 sm:px-6">
                <p id="admin-listing-count" role="status" aria-live="polite">
                    Showing {{ $listingRows->count() }} listings
                </p>
            </footer>
        </section>
    </section>

    {{-- Listing details and moderation modal --}}
    <div id="admin-listing-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4"
        role="dialog" aria-modal="true" aria-labelledby="admin-modal-title">

        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-blue-700">Marketplace moderation</p>
                    <h2 id="admin-modal-title" class="mt-1 text-xl font-bold text-slate-900">Listing Details</h2>
                </div>
                <button type="button" id="admin-modal-close"
                    class="neutral-action rounded-lg bg-transparent px-2 text-2xl text-slate-400 hover:bg-transparent"
                    aria-label="Close modal">&times;</button>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Material</p>
                <p id="detail-material" class="mt-1 text-lg font-bold text-slate-900">—</p>
                <div class="mt-3 overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <img id="detail-photo" alt="" class="hidden max-h-64 w-full object-contain">
                    <div id="detail-photo-placeholder" class="flex h-40 items-center justify-center text-sm text-slate-400">
                        No material photo
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Supplier account</p>
                        <p id="detail-supplier" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Unit price</p>
                        <p id="detail-price" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Listing status</p>
                        <p id="detail-status" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Availability</p>
                        <p id="detail-availability" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Listed date</p>
                        <p id="detail-listed" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-950">Admin actions</p>
                <p class="mt-1 text-xs leading-5 text-blue-800">
                    Hiding a listing removes it from normal marketplace browsing while keeping it available for admin
                    review. Removing a listing is a stronger moderation action.
                </p>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button type="button" id="admin-hide-listing"
                    class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-800 hover:bg-amber-100">
                    Hide Listing
                </button>

                <button type="button" id="admin-restore-listing"
                    class="hidden rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 hover:bg-emerald-100">
                    Restore Listing
                </button>

                <button type="button" id="admin-remove-listing"
                    class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                    Remove Listing
                </button>
            </div>
        </div>
    </div>

    {{-- Action confirmation modal --}}
    <div id="admin-action-confirm" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 p-4"
        role="dialog" aria-modal="true">

        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <h2 id="admin-confirm-title" class="text-lg font-bold text-slate-900">Confirm action</h2>
            <p id="admin-confirm-message" class="mt-2 text-sm leading-6 text-slate-600"></p>

            <div id="admin-remove-reason-wrap" class="mt-4 hidden">
                <label for="admin-remove-reason" class="text-sm font-semibold text-slate-700">Removal reason for supplier</label>
                <textarea id="admin-remove-reason" rows="4" maxlength="1000" minlength="5"
                    class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    placeholder="Explain why this listing is being removed."></textarea>
                <p id="admin-remove-reason-error" class="mt-1 hidden text-xs font-medium text-rose-600">Enter at least 5 characters so the supplier understands the reason.</p>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="admin-confirm-cancel"
                    class="cancel-button rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700">
                    Cancel
                </button>
                <button type="button" id="admin-confirm-action"
                    class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white">
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <form id="admin-remove-listing-form" method="POST" class="hidden">
        @csrf
        <input id="admin-remove-listing-reason" type="hidden" name="reason" value="">
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const page = document.getElementById('marketplace-monitoring-page');
            if (!page) return;

            const rows = Array.from(page.querySelectorAll('.admin-listing-row'));
            const search = document.getElementById('admin-listing-search');
            const statusFilter = document.getElementById('admin-listing-status');
            const availabilityFilter = document.getElementById('admin-listing-availability');
            const noResults = document.getElementById('admin-listing-no-results');
            const resultCount = document.getElementById('admin-listing-count');

            function filterListings() {
                const query = search.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach(row => {
                    const matchesSearch = row.dataset.search.includes(query);
                    const matchesStatus = !statusFilter.value || row.dataset.status === statusFilter.value;
                    const matchesAvailability = !availabilityFilter.value ||
                        row.dataset.availability === availabilityFilter.value;

                    const show = matchesSearch && matchesStatus && matchesAvailability;
                    row.classList.toggle('hidden', !show);

                    if (show) visible++;
                });

                noResults.classList.toggle('hidden', visible !== 0 || rows.length === 0);
                resultCount.textContent = `Showing ${visible} of ${rows.length} listings`;
            }

            search.addEventListener('input', filterListings);
            statusFilter.addEventListener('change', filterListings);
            availabilityFilter.addEventListener('change', filterListings);

            const detailsModal = document.getElementById('admin-listing-modal');
            const confirmModal = document.getElementById('admin-action-confirm');

            const detailMaterial = document.getElementById('detail-material');
            const detailSupplier = document.getElementById('detail-supplier');
            const detailPrice = document.getElementById('detail-price');
            const detailStatus = document.getElementById('detail-status');
            const detailAvailability = document.getElementById('detail-availability');
            const detailListed = document.getElementById('detail-listed');
            const detailPhoto = document.getElementById('detail-photo');
            const detailPhotoPlaceholder = document.getElementById('detail-photo-placeholder');

            const hideButton = document.getElementById('admin-hide-listing');
            const restoreButton = document.getElementById('admin-restore-listing');
            const removeButton = document.getElementById('admin-remove-listing');
            const removalReasonWrap = document.getElementById('admin-remove-reason-wrap');
            const removalReasonInput = document.getElementById('admin-remove-reason');
            const removalReasonError = document.getElementById('admin-remove-reason-error');

            let selectedRow = null;
            let pendingAction = null;

            function openDetails(row) {
                selectedRow = row;

                detailMaterial.textContent = row.dataset.material || '—';
                detailSupplier.textContent = row.dataset.supplier || '—';
                const unitPrice = Number(row.dataset.price);
                detailPrice.textContent = row.dataset.price === '' || !Number.isFinite(unitPrice) ?
                    '—' :
                    'MMK ' + unitPrice.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                detailStatus.textContent = row.dataset.status || '—';
                detailAvailability.textContent = row.dataset.availability || '—';
                detailListed.textContent = row.dataset.listed || '—';
                detailPhoto.alt = row.dataset.photoUrl ? 'Photo of ' + row.dataset.material : '';
                detailPhoto.classList.toggle('hidden', !row.dataset.photoUrl);
                detailPhotoPlaceholder.classList.toggle('hidden', Boolean(row.dataset.photoUrl));
                detailPhoto.onerror = function() {
                    this.classList.add('hidden');
                    detailPhotoPlaceholder.classList.remove('hidden');
                };
                if (row.dataset.photoUrl) {
                    detailPhoto.src = row.dataset.photoUrl;
                } else {
                    detailPhoto.removeAttribute('src');
                }

                const currentStatus = row.dataset.status;

                hideButton.classList.toggle('hidden', currentStatus !== 'published');
                restoreButton.classList.toggle('hidden', currentStatus !== 'hidden');
                removeButton.classList.toggle('hidden', ['removed', 'rejected'].includes(currentStatus));

                detailsModal.classList.remove('hidden');
                detailsModal.classList.add('flex');
            }

            function closeDetails() {
                detailsModal.classList.add('hidden');
                detailsModal.classList.remove('flex');
            }

            function askConfirmation(action) {
                if (!selectedRow) return;

                pendingAction = action;

                const title = document.getElementById('admin-confirm-title');
                const message = document.getElementById('admin-confirm-message');
                const confirmButton = document.getElementById('admin-confirm-action');

                const settings = {
                    hide: {
                        title: 'Hide this listing?',
                        message: 'This listing will no longer be visible in the marketplace. You can restore it later.',
                        button: 'Hide Listing',
                        color: 'bg-amber-600 hover:bg-amber-700'
                    },
                    restore: {
                        title: 'Restore this listing?',
                        message: 'This listing will become visible in the marketplace again.',
                        button: 'Restore Listing',
                        color: 'bg-emerald-600 hover:bg-emerald-700'
                    },
                    remove: {
                        title: 'Remove this listing?',
                        message: 'This listing will be removed from the supplier marketplace. The supplier will be able to see the reason you provide.',
                        button: 'Remove Listing',
                        color: 'bg-rose-600 hover:bg-rose-700'
                    },
                };

                const config = settings[action];

                title.textContent = config.title;
                message.textContent = config.message;
                confirmButton.textContent = config.button;
                confirmButton.className = 'rounded-xl px-5 py-2.5 text-sm font-semibold text-white ' + config.color;
                removalReasonWrap.classList.toggle('hidden', action !== 'remove');
                removalReasonError.classList.add('hidden');
                removalReasonInput.value = '';

                confirmModal.classList.remove('hidden');
                confirmModal.classList.add('flex');
                if (action === 'remove') removalReasonInput.focus();
            }

            rows.forEach(row => {
                row.querySelector('.admin-view-listing').addEventListener('click', function() {
                    openDetails(row);
                });
            });

            document.getElementById('admin-modal-close').addEventListener('click', closeDetails);

            hideButton.addEventListener('click', () => askConfirmation('hide'));
            restoreButton.addEventListener('click', () => askConfirmation('restore'));
            removeButton.addEventListener('click', () => askConfirmation('remove'));

            document.getElementById('admin-confirm-cancel').addEventListener('click', function() {
                confirmModal.classList.add('hidden');
                confirmModal.classList.remove('flex');
                pendingAction = null;
            });

            document.getElementById('admin-confirm-action').addEventListener('click', function() {
                if (!selectedRow || !pendingAction) return;

                if (pendingAction === 'remove') {
                    const reason = removalReasonInput.value.trim();
                    if (reason.length < 5) {
                        removalReasonError.classList.remove('hidden');
                        removalReasonInput.focus();
                        return;
                    }

                    const form = document.getElementById('admin-remove-listing-form');
                    form.action = selectedRow.dataset.removeUrl;
                    document.getElementById('admin-remove-listing-reason').value = reason;
                    form.requestSubmit();
                    return;
                }

                const newStatus = {
                    hide: 'hidden',
                    restore: 'published',
                    remove: 'removed'
                } [pendingAction];

                selectedRow.dataset.status = newStatus;

                const statusCell = selectedRow.children[3];
                statusCell.innerHTML = '';

                const badge = document.createElement('span');
                badge.className =
                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset';

                const tones = {
                    published: 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                    hidden: 'bg-amber-50 text-amber-700 ring-amber-600/10',
                    removed: 'bg-rose-50 text-rose-700 ring-rose-600/10'
                };

                badge.className += ' ' + tones[newStatus];
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                statusCell.appendChild(badge);

                confirmModal.classList.add('hidden');
                confirmModal.classList.remove('flex');
                closeDetails();

                pendingAction = null;
                filterListings();

                alert('This moderation action is not connected to a database route yet.');
            });
        });
    </script>
@endsection
