@extends('layouts.app')

@section('title', 'Production Overview')

@section('content')
    @php
        $totalPlans = count($plans ?? []);
        $activePlans = count(array_filter($plans ?? [], fn ($plan) => in_array($plan['status'], ['Pending', 'In Progress'], true)));
        $completedPlans = count(array_filter($plans ?? [], fn ($plan) => $plan['status'] === 'Completed'));
        $delayedPlans = count(array_filter($plans ?? [], fn ($plan) => $plan['status'] === 'Delayed'));
        $plannedOutput = array_sum(array_column($plans ?? [], 'quantity'));
        $completedOutput = array_sum(array_column($plans ?? [], 'completedQuantity'));
        $overallProgress = $plannedOutput > 0 ? min(100, (int) round($completedOutput * 100 / $plannedOutput)) : 0;
    @endphp
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-violet-700">Business Overview / Operations</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Production Overview</h1>
                <p class="mt-2 text-sm text-slate-600">Track assigned work, finished output, and upcoming production deadlines.</p>
            </div>
            <a href="{{ route('role.production-plans.create', ['roleSlug' => $roleSlug]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-violet-800">
                <x-icon name="plus" class="h-4 w-4" /> Create production plan
            </a>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">Total plans</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalPlans) }}</p><p class="mt-1 text-xs text-slate-500">All plans assigned by your business</p></article>
            <article class="rounded-2xl border border-blue-100 bg-blue-50 p-5 shadow-sm"><p class="text-sm font-medium text-blue-800">Active plans</p><p class="mt-2 text-3xl font-bold text-blue-950">{{ number_format($activePlans) }}</p><p class="mt-1 text-xs text-blue-800">Pending or in progress</p></article>
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm"><p class="text-sm font-medium text-emerald-800">Completed plans</p><p class="mt-2 text-3xl font-bold text-emerald-950">{{ number_format($completedPlans) }}</p><p class="mt-1 text-xs text-emerald-800">Plans that reached their target</p></article>
            <article class="rounded-2xl border border-rose-100 bg-rose-50 p-5 shadow-sm"><p class="text-sm font-medium text-rose-800">Delayed plans</p><p class="mt-2 text-3xl font-bold text-rose-950">{{ number_format($delayedPlans) }}</p><p class="mt-1 text-xs text-rose-800">Past due and not completed</p></article>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4"><div><h2 class="font-bold text-slate-900">Business production output</h2><p class="mt-1 text-sm text-slate-500">Actual reported units compared with all assigned plan targets.</p></div><span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">{{ $overallProgress }}% complete</span></div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Completed output</p><p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($completedOutput) }} <span class="text-sm font-medium text-slate-500">pieces</span></p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Planned output</p><p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($plannedOutput) }} <span class="text-sm font-medium text-slate-500">pieces</span></p></div>
                </div>
                <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-violet-600 transition-all" style="width: {{ $overallProgress }}%"></div></div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="font-bold text-slate-900">Plan health</h2><p class="mt-1 text-sm text-slate-500">Current status of assigned production work.</p>
                <div class="mt-5 space-y-4">
                    @foreach ([['label' => 'In progress or pending', 'count' => $activePlans, 'class' => 'bg-blue-500'], ['label' => 'Completed', 'count' => $completedPlans, 'class' => 'bg-emerald-500'], ['label' => 'Delayed', 'count' => $delayedPlans, 'class' => 'bg-rose-500']] as $status)
                        @php($ratio = $totalPlans > 0 ? (int) round($status['count'] * 100 / $totalPlans) : 0)
                        <div><div class="mb-1.5 flex justify-between text-sm"><span class="text-slate-600">{{ $status['label'] }}</span><span class="font-semibold text-slate-900">{{ $status['count'] }}</span></div><div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full {{ $status['class'] }}" style="width: {{ $ratio }}%"></div></div></div>
                    @endforeach
                </div>
            </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"><div><h2 class="font-bold text-slate-900">Assigned production plans</h2><p class="mt-1 text-sm text-slate-500">Live progress reported by your production employees.</p></div><a href="{{ route('role.production-plans.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700 hover:text-violet-900">Manage plans →</a></header>
            <div class="overflow-x-auto"><table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3 font-semibold">Plan</th><th class="px-5 py-3 font-semibold">Product</th><th class="px-5 py-3 font-semibold">Assigned employee</th><th class="px-5 py-3 font-semibold">Output progress</th><th class="px-5 py-3 font-semibold">Due date</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($plans as $plan)
                        @php($statusStyle = match ($plan['status']) { 'Completed' => 'bg-emerald-50 text-emerald-700', 'Delayed' => 'bg-rose-50 text-rose-700', 'In Progress' => 'bg-blue-50 text-blue-700', default => 'bg-slate-100 text-slate-700' })
                        <tr class="hover:bg-slate-50/70"><td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $plan['id'] }}</p><p class="mt-0.5 text-xs text-slate-500">{{ ucfirst($plan['priority'] ?? 'normal') }} priority</p></td><td class="px-5 py-4 font-medium text-slate-800">{{ $plan['product'] }}</td><td class="px-5 py-4 text-slate-600">{{ $plan['manager'] ?: 'Unassigned' }}</td><td class="px-5 py-4"><div class="flex items-center gap-3"><div class="h-2 w-28 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-violet-600" style="width: {{ (int) $plan['progress'] }}%"></div></div><span class="text-xs font-semibold tabular-nums text-slate-700">{{ number_format($plan['completedQuantity']) }} / {{ number_format($plan['quantity']) }}</span></div></td><td class="px-5 py-4 text-slate-600">{{ $plan['expectedDate'] ? \Illuminate\Support\Carbon::parse($plan['expectedDate'])->format('M j, Y') : '—' }}</td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle }}">{{ $plan['status'] }}</span></td><td class="px-5 py-4 text-right"><a href="{{ route('role.production-plans.show', ['roleSlug' => $roleSlug, 'plan' => $plan['recordId']]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-white">Details</a></td></tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center"><p class="font-semibold text-slate-900">No production plans yet</p><p class="mt-1 text-sm text-slate-500">Create a plan and assign it to an approved employee to begin tracking production.</p><a href="{{ route('role.production-plans.create', ['roleSlug' => $roleSlug]) }}" class="mt-4 inline-flex rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-800">Create your first plan</a></td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
