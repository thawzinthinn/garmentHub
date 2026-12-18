@extends('layouts.app')

@section('title', 'Production Plans')

@section('content')
    <div class="min-h-screen space-y-6 bg-slate-50/50 p-4 sm:p-6 lg:p-8">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <span>Business Overview</span><span>/</span>
                    <span class="font-medium text-blue-700">Production Plans</span>
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Production Plans</h1>
                <p class="mt-1 text-sm text-slate-500">Plan upcoming production and review your production history.</p>
            </div>
            <a href="{{ route('role.production-plans.create', ['roleSlug' => request()->route('roleSlug')]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                <x-icon name="plus" class="h-4 w-4" />
                Create Production Plan
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between"><p class="text-sm font-medium text-slate-500">Total Plans</p><span class="rounded-lg bg-blue-50 p-2 text-blue-700"><x-icon name="clipboard-list" class="h-5 w-5" /></span></div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ $planSummary['total'] ?? 0 }}</p><p class="mt-1 text-xs text-slate-400">All production plans</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between"><p class="text-sm font-medium text-slate-500">Scheduled</p><span class="rounded-lg bg-blue-50 p-2 text-blue-600"><x-icon name="calendar-days" class="h-5 w-5" /></span></div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ $planSummary['scheduled'] ?? 0 }}</p><p class="mt-1 text-xs text-slate-400">Waiting to start</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between"><p class="text-sm font-medium text-slate-500">In Progress</p><span class="rounded-lg bg-amber-50 p-2 text-amber-600"><x-icon name="clock" class="h-5 w-5" /></span></div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ $planSummary['in_progress'] ?? 0 }}</p><p class="mt-1 text-xs text-slate-400">Currently being produced</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between"><p class="text-sm font-medium text-slate-500">Completed</p><span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><x-icon name="circle-check" class="h-5 w-5" /></span></div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ $planSummary['completed'] ?? 0 }}</p><p class="mt-1 text-xs text-slate-400">Finished plans</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div><h2 class="text-base font-bold text-slate-900">Production History</h2><p class="mt-1 text-sm text-slate-500">Review plans, schedules, assigned employees, and progress.</p></div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative">
                        <span class="sr-only">Search production plans</span>
                        <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input type="search" data-plan-search placeholder="Search plans..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">
                    </label>
                    <div class="relative">
                        <select data-plan-status aria-label="Filter by status"
                            class="w-full appearance-none rounded-xl border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-600 outline-none focus:border-blue-500">
                            <option value="all">All Statuses</option><option value="scheduled">Scheduled</option><option value="in_progress">In Progress</option><option value="completed">Completed</option><option value="delayed">Delayed</option><option value="cancelled">Cancelled</option>
                        </select>
                        <svg aria-hidden="true"
                            class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr>
                        <th class="px-5 py-4 font-semibold">Plan</th><th class="px-5 py-4 font-semibold">Product</th><th class="px-5 py-4 font-semibold">Assigned Employee</th><th class="px-5 py-4 font-semibold">Schedule</th><th class="px-5 py-4 font-semibold">Status</th><th class="px-5 py-4 font-semibold">Progress</th><th class="px-5 py-4 text-right font-semibold">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse (($plans ?? []) as $plan)
                            <tr data-production-plan-row data-status="{{ $plan['status'] }}" data-search="{{ strtolower($plan['plan_number'] . ' ' . $plan['product_name'] . ' ' . $plan['employee_name']) }}" class="hover:bg-slate-50">
                                <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $plan['plan_number'] }}</p><p class="mt-1 text-xs text-slate-500">{{ ucfirst($plan['priority']) }} priority</p></td>
                                <td class="px-5 py-4 font-medium text-slate-700">{{ $plan['product_name'] }}@if (!empty($plan['product_variant_label']))<span class="mt-1 block text-xs font-normal text-slate-500">{{ $plan['product_variant_label'] }}</span>@endif</td>
                                <td class="px-5 py-4 text-slate-600">{{ $plan['employee_name'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $plan['start_date'] }} – {{ $plan['expected_completion_date'] }}</td>
                                <td class="px-5 py-4"><span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-blue-50 text-blue-700' => $plan['status'] === 'scheduled',
                                    'bg-blue-50 text-blue-700' => $plan['status'] === 'in_progress',
                                    'bg-emerald-50 text-emerald-700' => $plan['status'] === 'completed',
                                    'bg-amber-50 text-amber-700' => $plan['status'] === 'delayed',
                                ])>{{ ucwords(str_replace('_', ' ', $plan['status'])) }}</span></td>
                                <td class="px-5 py-4"><div class="flex items-center gap-2"><div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-600" style="width: {{ $plan['progress'] }}%"></div></div><span class="text-xs font-semibold text-slate-600">{{ $plan['progress'] }}%</span></div><p class="mt-1 text-xs text-slate-400">{{ number_format($plan['completed_quantity']) }} / {{ number_format($plan['planned_quantity']) }} pcs</p></td>
                                <td class="px-5 py-4 text-right"><form method="POST" action="{{ route('role.production-plans.destroy', ['roleSlug' => request()->route('roleSlug'), 'plan' => $plan['id']]) }}" onsubmit="return confirm('Delete this production plan?')">@csrf @method('DELETE')<button type="submit" class="neutral-action inline-flex items-center gap-1.5 rounded-lg border border-rose-600 bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:border-rose-700 hover:bg-rose-700"><x-icon name="trash-2" class="h-3.5 w-3.5" />Delete</button></form></td>
                            </tr>
                        @empty
                        <tr data-no-plans><td colspan="7" class="px-5 py-16 text-center">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"><x-icon name="clipboard-list" class="h-7 w-7" /></span>
                            <h3 class="mt-4 text-sm font-semibold text-slate-800">No production plans yet</h3>
                            <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Your production history will appear here after you create a plan and assign it to an employee.</p>
                            <a href="{{ route('role.production-plans.create', ['roleSlug' => request()->route('roleSlug')]) }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800"><x-icon name="plus" class="h-4 w-4" />Create your first plan</a>
                        </td></tr>
                        @endforelse
                        @if (count($plans ?? []) > 0)
                            <tr data-no-matches hidden><td colspan="7" class="px-5 py-12 text-center text-sm text-slate-500">No production plans match your search and status filter.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-xs text-slate-500"><span data-plan-count>Showing {{ count($plans ?? []) }} production plans</span><div class="flex gap-2"><button type="button" disabled class="rounded-lg border border-slate-200 px-3 py-1.5 opacity-50">Previous</button><button type="button" disabled class="rounded-lg border border-slate-200 px-3 py-1.5 opacity-50">Next</button></div></div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.querySelector('[data-plan-search]');
            const statusFilter = document.querySelector('[data-plan-status]');
            const rows = [...document.querySelectorAll('[data-production-plan-row]')];
            const noMatches = document.querySelector('[data-no-matches]');
            const countLabel = document.querySelector('[data-plan-count]');

            if (!searchInput || !statusFilter) return;

            const filterPlans = () => {
                const query = searchInput.value.trim().toLowerCase();
                const selectedStatus = statusFilter.value;
                let visibleCount = 0;

                rows.forEach((row) => {
                    const matchesSearch = row.dataset.search.includes(query);
                    const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
                    const visible = matchesSearch && matchesStatus;
                    row.hidden = !visible;
                    if (visible) visibleCount++;
                });

                if (noMatches) noMatches.hidden = visibleCount !== 0;
                if (countLabel) {
                    countLabel.textContent = `Showing ${visibleCount} of ${rows.length} production plans`;
                }
            };

            searchInput.addEventListener('input', filterPlans);
            statusFilter.addEventListener('change', filterPlans);
        });
    </script>
@endsection
