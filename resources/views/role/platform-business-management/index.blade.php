@extends('layouts.app')

@section('title', __('Business Account Management'))
@section('description', __('Manage registered business accounts across GarmentHub.'))
@section('hidePageHeading', 'true')

@section('content')

@php
    $businesses = data_get($platformData, 'businesses', collect());
    $metrics = data_get($platformData, 'metrics', []);
@endphp

<div id="business-management-page" class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-400">
                <span>Platform Admin</span>
                <span>/</span>
                <span class="text-blue-600">Business Management</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                Business Account Management
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitor and manage businesses registered on the GarmentHub platform.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Platform overview
            </span>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total businesses</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01" />
                    </svg>
                </span>
            </div>
            <div id="total-count" class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($metrics['total'] ?? 0) }}</div>
            <p class="mt-1 text-xs text-slate-400">All registered businesses</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Active businesses</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
            </div>
            <div id="active-count" class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($metrics['active'] ?? 0) }}</div>
            <p class="mt-1 text-xs text-slate-400">Currently active accounts</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Suspended businesses</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9v4m0 4h.01M10.3 3.86L2.82 17a2 2 0 001.74 3h14.88a2 2 0 001.74-3L13.7 3.86a2 2 0 00-3.48 0z" />
                    </svg>
                </span>
            </div>
            <div id="suspended-count" class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($metrics['suspended'] ?? 0) }}</div>
            <p class="mt-1 text-xs text-slate-400">Accounts with restricted access</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Inactive businesses</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div id="inactive-count" class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($metrics['inactive'] ?? 0) }}</div>
            <p class="mt-1 text-xs text-slate-400">Currently inactive accounts</p>
        </div>
    </div>

    {{-- Business list --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Registered businesses</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        View business information and manage account status.
                    </p>
                </div>

                <div class="relative w-full lg:max-w-sm">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-width="1.8" d="m20 20-4-4" />
                    </svg>
                    <input id="business-search" type="search" aria-label="Search business accounts" placeholder="Search business, code, or owner..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>

            {{-- Filters --}}
            <div class="mt-5 flex flex-wrap items-center gap-2" id="business-filters">
                <button type="button" data-filter="All"
                    class="neutral-action business-filter rounded-lg border border-blue-200 bg-white px-3.5 py-2 text-xs font-semibold text-blue-700 ring-1 ring-blue-100 hover:bg-blue-50">
                    All businesses <span class="ml-1 text-blue-500">{{ number_format($metrics['total'] ?? 0) }}</span>
                </button>
                <button type="button" data-filter="Active"
                    class="neutral-action business-filter rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                    Active <span class="ml-1 text-slate-400">{{ number_format($metrics['active'] ?? 0) }}</span>
                </button>
                <button type="button" data-filter="Inactive"
                    class="neutral-action business-filter rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                    Inactive <span class="ml-1 text-slate-400">{{ number_format($metrics['inactive'] ?? 0) }}</span>
                </button>
                <button type="button" data-filter="Suspended"
                    class="neutral-action business-filter rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                    Suspended <span class="ml-1 text-slate-400">{{ number_format($metrics['suspended'] ?? 0) }}</span>
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left">
                <thead class="bg-slate-50">
                    <tr class="border-y border-slate-100">
                        <th class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Business</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Owner</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Registered</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Status</th>
                        <th
                            class="px-5 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Action</th>
                    </tr>
                </thead>

                <tbody id="business-table-body" class="divide-y divide-slate-100">
                    @forelse ($businesses as $business)
                        <tr class="business-row transition hover:bg-slate-50/80" data-id="{{ $business->business_code }}"
                            data-name="{{ $business->business_name }}" data-owner="{{ $business->owner_name }}"
                            data-email="{{ $business->business_email ?: $business->owner_email }}"
                            data-owner-email="{{ $business->owner_email ?: 'Not provided' }}"
                            data-phone="{{ $business->business_phone ?: 'Not provided' }}"
                            data-joined="{{ $business->created_at ? \Illuminate\Support\Carbon::parse($business->created_at)->format('M d, Y') : '—' }}"
                            data-status="{{ $business->status ?: 'Unknown' }}"
                            data-status-url="{{ $business->id ? route('role.businesses.status.update', ['roleSlug' => $roleSlug, 'business' => $business->id]) : '' }}"
                            data-photo-url="{{ $business->profile_photo_url ?? '' }}"
                            data-initials="{{ $business->initials ?: 'BU' }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xs font-bold text-blue-700">
                                        {{ $business->initials ?: 'BU' }}
                                        @if ($business->profile_photo_url)
                                            <img src="{{ $business->profile_photo_url }}" alt=""
                                                class="absolute inset-0 h-full w-full rounded-xl object-cover"
                                                onerror="this.remove()">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $business->business_name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">{{ $business->business_code ?: '—' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-slate-700">{{ $business->owner_name }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">{{ $business->business_email ?: $business->owner_email }}</p>
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-500">
                                {{ $business->created_at ? \Illuminate\Support\Carbon::parse($business->created_at)->format('M d, Y') : '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="status-badge inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ match ($business->status) {
                                'Active' => 'bg-emerald-50 text-emerald-700',
                                'Inactive' => 'bg-amber-50 text-amber-700',
                                'Suspended' => 'bg-rose-50 text-rose-700',
                                default => 'bg-slate-100 text-slate-600',
                            } }}">
                                    <span
                                        class="status-dot h-1.5 w-1.5 rounded-full
                                {{ match ($business->status) {
                                    'Active' => 'bg-emerald-500',
                                    'Inactive' => 'bg-amber-500',
                                    'Suspended' => 'bg-rose-500',
                                    default => 'bg-slate-400',
                                } }}"></span>
                                    {{ $business->status ?: 'Unknown' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <button type="button"
                                    aria-label="View details for {{ $business->business_name }}"
                                    class="neutral-action view-business rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                                    View details
                                </button>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Empty state --}}
        <div id="business-empty" class="hidden px-6 py-14 text-center">
            <div
                class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.7" />
                    <path stroke-linecap="round" stroke-width="1.7" d="m20 20-4-4" />
                </svg>
            </div>
            <h3 class="mt-3 text-sm font-semibold text-slate-800">No businesses found</h3>
            <p class="mt-1 text-xs text-slate-500">Try changing your search or status filter.</p>
        </div>

        {{-- Footer --}}
        <div
            class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p id="business-result-count" class="text-xs text-slate-500">
                Showing {{ number_format($metrics['total'] ?? 0) }} registered businesses
            </p>
        </div>
    </div>
</div>

{{-- Business details drawer --}}
<div id="business-drawer-overlay" class="fixed inset-0 z-[70] hidden bg-slate-900/40 backdrop-blur-[2px]"></div>

<aside id="business-drawer" role="dialog" aria-modal="true" aria-labelledby="drawer-name"
    class="fixed inset-y-0 right-0 z-[80] flex w-full max-w-lg translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">

    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
        <div>
            <h2 class="text-base font-bold text-slate-900">Business details</h2>
            <p class="mt-1 text-xs text-slate-500">Review business account information.</p>
        </div>
        <button type="button" id="close-business-drawer"
            class="neutral-action rounded-lg bg-transparent p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.8" d="m18 6-12 12M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto p-6">
        <div class="flex items-center gap-4">
            <div
                class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-lg font-bold text-blue-700">
                <span id="drawer-initials">BU</span>
                <img id="drawer-photo" alt=""
                    class="absolute inset-0 hidden h-full w-full rounded-2xl object-cover">
            </div>
            <div class="min-w-0">
                <h3 id="drawer-name" class="text-lg font-bold text-slate-900">Select a business</h3>
                <p id="drawer-id" class="mt-1 text-xs text-slate-400"></p>
                <div id="drawer-status"
                    class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"></div>
            </div>
        </div>

        <div class="mt-7">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Business information</h4>
            <div class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                <div class="flex justify-between gap-4 p-4">
                    <span class="text-xs text-slate-500">Business email</span>
                    <span id="drawer-email" class="break-all text-right text-xs font-semibold text-slate-800">—</span>
                </div>
                <div class="flex justify-between gap-4 p-4">
                    <span class="text-xs text-slate-500">Business phone</span>
                    <span id="drawer-phone" class="text-right text-xs font-semibold text-slate-800">—</span>
                </div>
                <div class="flex justify-between gap-4 p-4">
                    <span class="text-xs text-slate-500">Registration date</span>
                    <span id="drawer-joined" class="text-right text-xs font-semibold text-slate-800">—</span>
                </div>
            </div>
        </div>

        <div class="mt-7">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Business owner</h4>
            <div class="mt-3 space-y-4 rounded-xl border border-slate-200 p-4">
                <div>
                    <p class="text-xs text-slate-400">Owner name</p>
                    <p id="drawer-owner" class="mt-1 text-sm font-semibold text-slate-800">—</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Account email</p>
                    <p id="drawer-owner-email" class="mt-1 break-all text-sm font-medium text-slate-700">—</p>
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-xl bg-slate-50 p-4">
            <p class="text-xs font-semibold text-slate-700">Account management</p>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Suspend an active account to restrict access, or reactivate a suspended account. Account
                status changes are saved immediately after confirmation.
            </p>
        </div>
    </div>

    <div class="border-t border-slate-100 bg-white p-5">
        <div class="flex gap-3">
            <button type="button" id="drawer-close-bottom"
                class="neutral-action flex-1 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Close
            </button>
            <button type="button" id="drawer-status-action"
                class="flex-1 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700">
                Suspend account
            </button>
        </div>
    </div>
</aside>

<form id="business-status-form" method="POST" class="hidden">
    @csrf
    <input id="business-status-value" type="hidden" name="status" value="">
    <button type="submit" tabindex="-1" aria-hidden="true"></button>
</form>

{{-- Confirmation modal --}}
<div id="business-confirm-overlay" role="dialog" aria-modal="true" aria-labelledby="confirm-title"
    class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[2px]">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <div id="confirm-icon"
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M12 9v4m0 4h.01M10.3 3.86L2.82 17a2 2 0 001.74 3h14.88a2 2 0 001.74-3L13.7 3.86a2 2 0 00-3.48 0z" />
            </svg>
        </div>

        <h3 id="confirm-title" class="mt-4 text-lg font-bold text-slate-900">Suspend business account?</h3>
        <p id="confirm-description" class="mt-2 text-sm leading-6 text-slate-500">
            Are you sure you want to suspend this business account?
        </p>

        <div class="mt-6 flex gap-3">
            <button type="button" id="cancel-confirm"
                class="cancel-button flex-1 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Cancel
            </button>
            <button type="button" id="confirm-business-action"
                class="flex-1 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                Confirm suspension
            </button>
        </div>
    </div>
</div>

<style>
    #business-management-page button:focus-visible,
    #business-management-page input:focus-visible,
    #business-drawer button:focus-visible,
    #business-confirm-overlay button:focus-visible {
        outline: 2px solid #8b5cf6;
        outline-offset: 2px;
    }

    #business-table-body tr {
        transition: background-color 150ms ease;
    }

    @media (max-width: 640px) {
        #business-drawer {
            max-width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const page = document.getElementById('business-management-page');

        if (!page) return;

        const rows = Array.from(document.querySelectorAll('.business-row'));
        const searchInput = document.getElementById('business-search');
        const filters = document.querySelectorAll('.business-filter');
        const emptyState = document.getElementById('business-empty');
        const resultCount = document.getElementById('business-result-count');

        const drawer = document.getElementById('business-drawer');
        const drawerOverlay = document.getElementById('business-drawer-overlay');
        const confirmOverlay = document.getElementById('business-confirm-overlay');

        let currentRow = null;
        let pendingAction = null;
        let activeFilter = 'All';

        function getStatus(row) {
            return row.dataset.status;
        }

        function updateSummary() {
            const counts = {
                Active: 0,
                Inactive: 0,
                Suspended: 0
            };

            rows.forEach(row => {
                const status = getStatus(row);
                if (counts[status] !== undefined) counts[status]++;
            });

            document.getElementById('total-count').textContent = rows.length.toLocaleString();
            document.getElementById('active-count').textContent = counts.Active.toLocaleString();
            document.getElementById('inactive-count').textContent = counts.Inactive.toLocaleString();
            document.getElementById('suspended-count').textContent = counts.Suspended.toLocaleString();
        }

        function applyFilters() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visible = 0;

            rows.forEach(row => {
                const searchText = [
                    row.dataset.name,
                    row.dataset.id,
                    row.dataset.owner,
                    row.dataset.email,
                    row.dataset.ownerEmail
                ].join(' ').toLowerCase();

                const matchesSearch = searchText.includes(keyword);
                const matchesStatus = activeFilter === 'All' || getStatus(row) === activeFilter;
                const show = matchesSearch && matchesStatus;

                row.classList.toggle('hidden', !show);

                if (show) visible++;
            });

            emptyState.classList.toggle('hidden', visible !== 0);
            resultCount.textContent = 'Showing ' + visible.toLocaleString() + ' of ' +
                rows.length.toLocaleString() + ' businesses';
        }

        filters.forEach(button => {
            button.addEventListener('click', function() {
                activeFilter = this.dataset.filter;

                filters.forEach(filter => {
                    filter.className =
                        'neutral-action business-filter rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50';
                });

                this.className =
                    'neutral-action business-filter rounded-lg border border-blue-200 bg-white px-3.5 py-2 text-xs font-semibold text-blue-700 ring-1 ring-blue-100 hover:bg-blue-50';

                applyFilters();
            });
        });

        searchInput.addEventListener('input', applyFilters);

        function openDrawer(row) {
            currentRow = row;

            document.getElementById('drawer-initials').textContent = row.dataset.initials;
            const drawerPhoto = document.getElementById('drawer-photo');
            drawerPhoto.classList.toggle('hidden', !row.dataset.photoUrl);
            drawerPhoto.alt = row.dataset.photoUrl ? row.dataset.owner + ' profile photo' : '';
            drawerPhoto.onerror = function() {
                this.classList.add('hidden');
            };
            if (row.dataset.photoUrl) {
                drawerPhoto.src = row.dataset.photoUrl;
            } else {
                drawerPhoto.removeAttribute('src');
            }
            document.getElementById('drawer-name').textContent = row.dataset.name;
            document.getElementById('drawer-id').textContent = row.dataset.id;
            document.getElementById('drawer-owner').textContent = row.dataset.owner;
            document.getElementById('drawer-email').textContent = row.dataset.email;
            document.getElementById('drawer-owner-email').textContent = row.dataset.ownerEmail;
            document.getElementById('drawer-phone').textContent = row.dataset.phone;
            document.getElementById('drawer-joined').textContent = row.dataset.joined;

            updateDrawerStatus();

            drawerOverlay.classList.remove('hidden');
            requestAnimationFrame(() => drawer.classList.remove('translate-x-full'));
            document.body.classList.add('overflow-hidden');
        }

        function updateDrawerStatus() {
            if (!currentRow) return;

            const status = getStatus(currentRow);
            const statusElement = document.getElementById('drawer-status');
            const actionButton = document.getElementById('drawer-status-action');

            statusElement.textContent = status;
            statusElement.className = 'mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold';

            if (status === 'Active') {
                statusElement.classList.add('bg-emerald-50', 'text-emerald-700');
                actionButton.textContent = 'Suspend account';
                actionButton.className =
                    'flex-1 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700';
                actionButton.disabled = false;
            } else if (status === 'Suspended') {
                statusElement.classList.add('bg-rose-50', 'text-rose-700');
                actionButton.textContent = 'Reactivate account';
                actionButton.className =
                    'flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700';
                actionButton.disabled = false;
            } else {
                statusElement.classList.add('bg-amber-50', 'text-amber-700');
                actionButton.textContent = status === 'Inactive' ? 'Inactive account' : 'Status unavailable';
                actionButton.className =
                    'flex-1 rounded-lg bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-400';
                actionButton.disabled = true;
            }
        }

        function closeDrawer() {
            drawer.classList.add('translate-x-full');
            drawerOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            currentRow = null;
        }

        document.querySelectorAll('.view-business').forEach(button => {
            button.addEventListener('click', function() {
                openDrawer(this.closest('.business-row'));
            });
        });

        document.getElementById('close-business-drawer').addEventListener('click', closeDrawer);
        document.getElementById('drawer-close-bottom').addEventListener('click', closeDrawer);
        drawerOverlay.addEventListener('click', closeDrawer);

        function openConfirmation(action) {
            if (!currentRow) return;

            pendingAction = action;

            const isSuspend = action === 'suspend';

            document.getElementById('confirm-title').textContent =
                isSuspend ? 'Suspend business account?' : 'Reactivate business account?';

            document.getElementById('confirm-description').textContent =
                isSuspend ?
                'Are you sure you want to suspend ' + currentRow.dataset.name +
                '? This will update the account status across the platform.' :
                'Are you sure you want to reactivate ' + currentRow.dataset.name +
                '? This will restore the account status across the platform.';

            const confirmButton = document.getElementById('confirm-business-action');
            confirmButton.textContent = isSuspend ? 'Confirm suspension' : 'Confirm reactivation';
            confirmButton.className = isSuspend ?
                'flex-1 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700' :
                'flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700';

            confirmOverlay.classList.remove('hidden');
            confirmOverlay.classList.add('flex');
        }

        document.getElementById('drawer-status-action').addEventListener('click', function() {
            if (!currentRow || this.disabled) return;

            openConfirmation(getStatus(currentRow) === 'Active' ? 'suspend' : 'reactivate');
        });

        function closeConfirmation() {
            confirmOverlay.classList.add('hidden');
            confirmOverlay.classList.remove('flex');
            pendingAction = null;
        }

        document.getElementById('cancel-confirm').addEventListener('click', closeConfirmation);

        confirmOverlay.addEventListener('click', function(event) {
            if (event.target === confirmOverlay) closeConfirmation();
        });

        document.getElementById('confirm-business-action').addEventListener('click', function() {
            if (!currentRow || !pendingAction) return;

            const form = document.getElementById('business-status-form');
            form.action = currentRow.dataset.statusUrl;
            document.getElementById('business-status-value').value =
                pendingAction === 'suspend' ? 'suspended' : 'active';
            form.requestSubmit();
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeConfirmation();
                closeDrawer();
            }
        });

        updateSummary();
        applyFilters();
    });
</script>
@endsection
