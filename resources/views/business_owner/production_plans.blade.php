@extends('layouts.app')

@section('title', 'Production Plans')

@section('content')
    @php
        $productionPlans = $plans ?? [];
        $totalProductionPlans = count($productionPlans);
        $completedProductionPlans = count(array_filter($productionPlans, fn ($plan) => $plan['progress'] >= 100));
        $delayedProductionPlans = count(array_filter(
            $productionPlans,
            fn ($plan) => $plan['progress'] < 100 && $plan['expected_completion_date'] < now()->toDateString()
        ));
        $activeProductionPlans = $totalProductionPlans - $completedProductionPlans - $delayedProductionPlans;
        $plannedOutput = array_sum(array_column($productionPlans, 'planned_quantity'));
        $completedOutput = array_sum(array_column($productionPlans, 'completed_quantity'));
        $overallProgress = $plannedOutput > 0
            ? min(100, (int) round($completedOutput * 100 / $plannedOutput))
            : 0;
    @endphp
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

        <section class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Business production output</h2>
                        <p class="mt-1 text-sm text-slate-500">Actual reported units compared with all assigned plan targets.</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $overallProgress }}% complete</span>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Completed output</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($completedOutput) }} <span class="text-sm font-medium text-slate-500">pieces</span></p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Planned output</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($plannedOutput) }} <span class="text-sm font-medium text-slate-500">pieces</span></p>
                    </div>
                </div>
                <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-blue-600 transition-all" style="width: {{ $overallProgress }}%"></div>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-bold text-slate-900">Plan health</h2>
                <p class="mt-1 text-sm text-slate-500">Current status of assigned production work.</p>
                <div class="mt-5 space-y-4">
                    @foreach ([['label' => 'In progress or pending', 'count' => $activeProductionPlans, 'class' => 'bg-blue-500'], ['label' => 'Completed', 'count' => $completedProductionPlans, 'class' => 'bg-emerald-500'], ['label' => 'Delayed', 'count' => $delayedProductionPlans, 'class' => 'bg-rose-500']] as $status)
                        @php($ratio = $totalProductionPlans > 0 ? (int) round($status['count'] * 100 / $totalProductionPlans) : 0)
                        <div>
                            <div class="mb-1.5 flex justify-between text-sm">
                                <span class="text-slate-600">{{ $status['label'] }}</span>
                                <span class="font-semibold text-slate-900">{{ $status['count'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full {{ $status['class'] }}" style="width: {{ $ratio }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                <div><h2 class="text-base font-bold text-slate-900">Production History</h2><p class="mt-1 text-sm text-slate-500">Review plans, schedules, assigned employees, and progress.</p></div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative">
                        <span class="sr-only">Search production plans</span>
                        <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input type="search" placeholder="Search plans..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">
                    </label>
                    <select aria-label="Filter by status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500"><option>All Statuses</option><option>Scheduled</option><option>In Progress</option><option>Completed</option><option>Cancelled</option></select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr>
                        <th class="px-5 py-4 font-semibold">Plan</th><th class="px-5 py-4 font-semibold">Product</th><th class="px-5 py-4 font-semibold">Assigned Employee</th><th class="px-5 py-4 font-semibold">Schedule</th><th class="px-5 py-4 font-semibold">Status</th><th class="px-5 py-4 font-semibold">Progress</th><th class="px-5 py-4 text-right font-semibold">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse (($plans ?? []) as $plan)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $plan['plan_number'] }}</p><p class="mt-1 text-xs text-slate-500">{{ ucfirst($plan['priority']) }} priority</p></td>
                                <td class="px-5 py-4 font-medium text-slate-700">{{ $plan['product_name'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $plan['employee_name'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $plan['start_date'] }} – {{ $plan['expected_completion_date'] }}</td>
                                <td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ ucfirst(str_replace('_', ' ', $plan['status'])) }}</span></td>
                                <td class="px-5 py-4"><div class="flex items-center gap-2"><div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-600" style="width: {{ $plan['progress'] }}%"></div></div><span class="text-xs font-semibold text-slate-600">{{ $plan['progress'] }}%</span></div><p class="mt-1 text-xs text-slate-400">{{ number_format($plan['completed_quantity']) }} / {{ number_format($plan['planned_quantity']) }} pcs</p></td>
                                <td class="px-5 py-4 text-right"><form method="POST" action="{{ route('role.production-plans.destroy', ['roleSlug' => request()->route('roleSlug'), 'plan' => $plan['id']]) }}" onsubmit="return confirm('Delete this production plan?')">@csrf @method('DELETE')<button type="submit" class="neutral-action inline-flex items-center gap-1.5 rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50"><x-icon name="trash-2" class="h-3.5 w-3.5" />Delete</button></form></td>
                            </tr>
                        @empty
                        <tr><td colspan="7" class="px-5 py-16 text-center">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"><x-icon name="clipboard-list" class="h-7 w-7" /></span>
                            <h3 class="mt-4 text-sm font-semibold text-slate-800">No production plans yet</h3>
                            <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Your production history will appear here after you create a plan and assign it to an employee.</p>
                            <a href="{{ route('role.production-plans.create', ['roleSlug' => request()->route('roleSlug')]) }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800"><x-icon name="plus" class="h-4 w-4" />Create your first plan</a>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-xs text-slate-500"><span>Showing {{ count($plans ?? []) }} production plans</span><div class="flex gap-2"><button type="button" disabled class="rounded-lg border border-slate-200 px-3 py-1.5 opacity-50">Previous</button><button type="button" disabled class="rounded-lg border border-slate-200 px-3 py-1.5 opacity-50">Next</button></div></div>
        </section>
    </div>
@endsection
