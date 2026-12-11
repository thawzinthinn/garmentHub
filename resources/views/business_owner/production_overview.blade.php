@extends('layouts.app')

@section('title', 'Production Overview')

@section('content')
    <div x-data="productionOverviewPage()" x-init="init()" @keydown.escape.window="closeModals()"
        class="min-h-screen space-y-6 bg-slate-50/50 p-4 sm:p-6 lg:p-8">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <span>Business Overview</span>
                    <span>/</span>
                    <span class="font-medium text-purple-700">Production Overview</span>
                </div>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Production Overview
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Monitor production performance and manage your production plans.
                </p>
            </div>

            <button type="button" @click="exportReport()"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                <x-icon name="download" class="h-4 w-4" />
                Export Report
            </button>
        </div>

        {{-- TABS --}}
        <div class="border-b border-slate-200">
            <nav class="flex gap-6" aria-label="Production sections">
                <button type="button" @click="activeTab = 'overview'"
                    :class="activeTab === 'overview'
                        ?
                        'border-purple-700 text-purple-700' :
                        'border-transparent text-slate-500 hover:text-slate-700'"
                    class="inline-flex items-center gap-2 border-b-2 px-1 py-4 text-sm font-semibold transition">
                    <x-icon name="layout-dashboard" class="h-4 w-4" />
                    Overview
                </button>

                <button type="button" @click="activeTab = 'plans'"
                    :class="activeTab === 'plans'
                        ?
                        'border-purple-700 text-purple-700' :
                        'border-transparent text-slate-500 hover:text-slate-700'"
                    class="inline-flex items-center gap-2 border-b-2 px-1 py-4 text-sm font-semibold transition">
                    <x-icon name="clipboard-list" class="h-4 w-4" />
                    Production Plans
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600" x-text="plans.length"></span>
                </button>
            </nav>
        </div>

        {{-- ====================================================== --}}
        {{-- OVERVIEW TAB --}}
        {{-- ====================================================== --}}
        <div x-show="activeTab === 'overview'" x-cloak class="space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Review your business's production performance.
                </p>

                <select x-model="selectedPeriod"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    <option value="this-month">This Month</option>
                    <option value="last-month">Last Month</option>
                    <option value="last-3-months">Last 3 Months</option>
                    <option value="this-year">This Year</option>
                </select>
            </div>

            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                        <x-icon name="factory" class="h-5 w-5" />
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Total Production Plans</p>
                    <h2 class="mt-1 text-3xl font-bold text-slate-900" x-text="summary.totalPlans"></h2>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-icon name="clock" class="h-5 w-5" />
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">In Progress</p>
                    <h2 class="mt-1 text-3xl font-bold text-slate-900" x-text="summary.inProgress"></h2>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Completed Plans</p>
                    <h2 class="mt-1 text-3xl font-bold text-slate-900" x-text="summary.completed"></h2>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="alert-triangle" class="h-5 w-5" />
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Delayed Plans</p>
                    <h2 class="mt-1 text-3xl font-bold text-slate-900" x-text="summary.delayed"></h2>
                </div>
            </div>

            {{-- PRODUCTION OUTPUT --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                    <h2 class="text-base font-bold text-slate-900">Production Output</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Compare actual production output with planned targets.
                    </p>

                    <div class="mt-6 flex items-center gap-4 text-xs font-medium text-slate-500">
                        <span class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-purple-600"></span>
                            Actual
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                            Target
                        </span>
                    </div>

                    <div class="mt-5">
                        <div x-show="chartData.length > 0" class="grid grid-cols-6 items-end gap-3 sm:gap-5">
                            <template x-for="month in chartData" :key="month.label">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-44 w-full items-end justify-center gap-1.5">
                                        <div class="w-3/5 max-w-8 rounded-t-md bg-purple-600"
                                            :style="`height: ${chartHeight(month.actual)}%`"></div>
                                        <div class="w-3/5 max-w-8 rounded-t-md bg-slate-200"
                                            :style="`height: ${chartHeight(month.target)}%`"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-500" x-text="month.label"></span>
                                </div>
                            </template>
                        </div>

                        <div x-show="chartData.length === 0"
                            class="flex h-44 flex-col items-center justify-center text-center">
                            <x-icon name="chart-no-axes-column-increasing" class="h-10 w-10 text-slate-300" />
                            <p class="mt-3 text-sm font-semibold text-slate-600">
                                No production data available
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                Actual output will appear when production reports are submitted.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-3">
                        <div>
                            <p class="text-xs text-slate-500">Actual Output</p>
                            <p class="mt-1 text-lg font-bold text-slate-900" x-text="formatNumber(totalActualOutput)"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Target Output</p>
                            <p class="mt-1 text-lg font-bold text-slate-900" x-text="formatNumber(totalTargetOutput)"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Target Achievement</p>
                            <p class="mt-1 text-lg font-bold text-purple-700" x-text="achievementRate + '%'"></p>
                        </div>
                    </div>
                </div>

                {{-- STATUS BREAKDOWN --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900">Production Status</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Current production plan distribution.
                    </p>

                    <div class="mt-7 space-y-6">
                        <template x-for="status in statusBreakdown" :key="status.name">
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-600" x-text="status.name"></span>
                                    <span class="text-sm font-semibold text-slate-900">
                                        <span x-text="status.count"></span>
                                        <span class="text-xs font-normal text-slate-400"
                                            x-text="`(${status.percentage}%)`"></span>
                                    </span>
                                </div>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full transition-all" :class="status.color"
                                        :style="`width: ${status.percentage}%`"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- RECENT PLANS --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Recent Production Plans</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            A quick look at your production plans.
                        </p>
                    </div>
                    <button type="button" @click="activeTab = 'plans'"
                        class="text-sm font-semibold text-purple-700 hover:text-purple-900">
                        View All Plans →
                    </button>
                </div>

                <div x-show="plans.length === 0" class="px-5 py-12 text-center">
                    <x-icon name="clipboard-list" class="mx-auto h-10 w-10 text-slate-300" />
                    <p class="mt-3 font-semibold text-slate-700">No production plans yet</p>
                    <p class="mt-1 text-sm text-slate-400">
                        Create a production plan to start managing your manufacturing schedule.
                    </p>
                    <button type="button" @click="openCreateModal()"
                        class="mt-4 rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                        Create Production Plan
                    </button>
                </div>

                <div x-show="plans.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Plan ID</th>
                                <th class="px-5 py-4 font-semibold">Product</th>
                                <th class="px-5 py-4 font-semibold">Quantity</th>
                                <th class="px-5 py-4 font-semibold">Progress</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="plan in plans.slice(0, 5)" :key="plan.id">
                                <tr>
                                    <td class="px-5 py-4 font-semibold text-purple-700" x-text="plan.id"></td>
                                    <td class="px-5 py-4 font-medium text-slate-800" x-text="plan.product"></td>
                                    <td class="px-5 py-4 text-slate-600" x-text="formatNumber(plan.quantity)"></td>
                                    <td class="px-5 py-4 text-slate-600" x-text="safeProgress(plan.progress) + '%'"></td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="statusClass(plan.status)" x-text="plan.status"></span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" @click="viewPlan(plan)"
                                            class="text-xs font-semibold text-purple-700 hover:text-purple-900">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ====================================================== --}}
        {{-- PRODUCTION PLANS TAB --}}
        {{-- ====================================================== --}}
        <div x-show="activeTab === 'plans'" x-cloak class="space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Production Plans</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Create production schedules and define required materials using BOM.
                    </p>
                </div>

                <button type="button" @click="openCreateModal()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                    <x-icon name="plus" class="h-4 w-4" />
                    Create Production Plan
                </button>
            </div>

            {{-- SEARCH AND FILTER --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">All Production Plans</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Review planned quantities, schedules, BOM requirements, and progress.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="search" x-model="planSearch" placeholder="Search plans..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-purple-500 sm:w-56">

                    <select x-model="planStatusFilter"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-purple-500">
                        <option value="all">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Delayed">Delayed</option>
                    </select>
                </div>
            </div>

            {{-- PLANS TABLE --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Plan ID</th>
                                <th class="px-5 py-4 font-semibold">Product</th>
                                <th class="px-5 py-4 font-semibold">Quantity</th>
                                <th class="px-5 py-4 font-semibold">Progress</th>
                                <th class="px-5 py-4 font-semibold">Start Date</th>
                                <th class="px-5 py-4 font-semibold">Expected Date</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="plan in filteredPlans" :key="plan.id">
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 font-semibold text-purple-700" x-text="plan.id"></td>
                                    <td class="px-5 py-4 font-semibold text-slate-800" x-text="plan.product"></td>
                                    <td class="px-5 py-4 text-slate-600" x-text="formatNumber(plan.quantity)"></td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-20 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full bg-purple-600"
                                                    :style="`width: ${safeProgress(plan.progress)}%`"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-600"
                                                x-text="safeProgress(plan.progress) + '%'"></span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                        x-text="formatDate(plan.startDate)"></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                        x-text="formatDate(plan.expectedDate)"></td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="statusClass(plan.status)" x-text="plan.status"></span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" @click="viewPlan(plan)"
                                            class="rounded-lg border border-purple-200 px-3 py-1.5 text-xs font-semibold text-purple-700 hover:bg-purple-50">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="filteredPlans.length === 0">
                                <td colspan="8" class="px-5 py-12 text-center">
                                    <x-icon name="clipboard-list" class="mx-auto h-10 w-10 text-slate-300" />
                                    <p class="mt-3 font-semibold text-slate-700">
                                        No production plans found
                                    </p>
                                    <p class="mt-1 text-sm text-slate-400">
                                        Try changing your search or create a new plan.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARDS --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    <template x-for="plan in filteredPlans" :key="plan.id">
                        <div class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-purple-700" x-text="plan.id"></p>
                                    <p class="mt-1 font-semibold text-slate-800" x-text="plan.product"></p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                    :class="statusClass(plan.status)" x-text="plan.status"></span>
                            </div>

                            <div class="flex justify-between text-xs text-slate-500">
                                <span>Production Quantity</span>
                                <span class="font-semibold text-slate-700" x-text="formatNumber(plan.quantity)"></span>
                            </div>

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-slate-500">Progress</span>
                                    <span class="font-semibold text-slate-700"
                                        x-text="safeProgress(plan.progress) + '%'"></span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-purple-600"
                                        :style="`width: ${safeProgress(plan.progress)}%`"></div>
                                </div>
                            </div>

                            <button type="button" @click="viewPlan(plan)"
                                class="w-full rounded-lg border border-purple-200 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50">
                                View Details
                            </button>
                        </div>
                    </template>

                    <div x-show="filteredPlans.length === 0" class="p-8 text-center text-sm text-slate-500">
                        No production plans found.
                    </div>
                </div>

                <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-4">
                    <p class="text-xs text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700" x-text="filteredPlans.length"></span>
                        of
                        <span class="font-semibold text-slate-700" x-text="plans.length"></span>
                        production plans
                    </p>
                </div>
            </div>
        </div>

        {{-- ====================================================== --}}
        {{-- CREATE PRODUCTION PLAN MODAL --}}
        {{-- ====================================================== --}}
        <div x-cloak x-show="showCreateModal" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-3 backdrop-blur-sm sm:p-6"
            @click.self="closeCreateModal()">

            <div x-show="showCreateModal" x-transition
                class="flex max-h-[95vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">

                {{-- MODAL HEADER --}}
                <div class="flex items-start justify-between border-b border-slate-100 px-5 py-4 sm:px-7">
                    <div>
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                                <x-icon name="clipboard-list" class="h-5 w-5" />
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">
                                    Create Production Plan
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Set production details and material requirements.
                                </p>
                            </div>
                        </div>
                    </div>

                    <button type="button" @click="closeCreateModal()"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Close modal">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                {{-- MODAL BODY --}}
                <div class="overflow-y-auto">
                    <form id="productionPlanForm" @submit.prevent="createPlan()" class="space-y-6 p-5 sm:p-7">

                        {{-- PRODUCTION INFORMATION --}}
                        <section>
                            <div class="mb-4">
                                <h3 class="text-sm font-bold text-slate-900">
                                    1. Production Information
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Enter the product, production quantity, schedule, and assigned manager.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                                        Product Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" x-model="form.product" required maxlength="180"
                                        placeholder="Enter product name"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                                        Production Quantity <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" min="1" step="1" x-model.number="form.quantity"
                                        required placeholder="e.g. 500"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                                    <p class="mt-1 text-xs text-slate-400">
                                        Total number of products to manufacture.
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                                        Production Manager
                                    </label>
                                    <input type="text" x-model="form.manager" placeholder="Enter assigned manager"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                                    <p class="mt-1 text-xs text-slate-400">
                                        Manager assignment will be connected to employee records later.
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                                        Start Date <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" x-model="form.startDate" :min="today" required
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                                    <p class="mt-1 text-xs text-slate-400">
                                        Today or a future date.
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                                        Expected Completion Date <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" x-model="form.expectedDate" :min="form.startDate || today"
                                        required
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                                    <p class="mt-1 text-xs text-slate-400">
                                        Must be on or after the start date.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <div class="border-t border-slate-100"></div>

                        {{-- BOM --}}
                        <section>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">
                                        2. Bill of Materials (BOM)
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Define the materials needed to manufacture one product unit.
                                    </p>
                                </div>

                                <button type="button" @click="addMaterial()"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-purple-200 px-3 py-2 text-sm font-semibold text-purple-700 transition hover:bg-purple-50">
                                    <x-icon name="plus" class="h-4 w-4" />
                                    Add Material
                                </button>
                            </div>

                            <div class="mt-4 space-y-3">
                                <template x-for="(material, index) in form.materials" :key="material.key">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                                        <div class="mb-3 flex items-center justify-between">
                                            <span class="text-xs font-bold uppercase tracking-wide text-slate-500"
                                                x-text="`Material ${index + 1}`"></span>

                                            <button type="button" @click="removeMaterial(index)"
                                                class="rounded-lg p-1.5 text-red-500 transition hover:bg-red-50"
                                                aria-label="Remove material">
                                                <x-icon name="trash-2" class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                            <div>
                                                <label class="mb-1.5 block text-xs font-medium text-slate-600">
                                                    Material Name <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" x-model="material.name" required
                                                    placeholder="e.g. Cotton Fabric"
                                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-purple-500">
                                            </div>

                                            <div>
                                                <label class="mb-1.5 block text-xs font-medium text-slate-600">
                                                    Quantity Per Unit <span class="text-red-500">*</span>
                                                </label>
                                                <input type="number" min="0.001" step="0.001"
                                                    x-model.number="material.perUnit" required placeholder="e.g. 1.5"
                                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-purple-500">
                                            </div>

                                            <div>
                                                <label class="mb-1.5 block text-xs font-medium text-slate-600">
                                                    Measurement Unit <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" x-model="material.unit" required
                                                    placeholder="e.g. yards, kg, pieces"
                                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-purple-500">
                                            </div>
                                        </div>

                                        <div
                                            class="mt-3 flex items-center justify-between rounded-lg bg-white px-3 py-2.5">
                                            <span class="text-xs font-medium text-slate-500">
                                                Total required for this plan
                                            </span>
                                            <span class="text-sm font-bold text-purple-700"
                                                x-text="formatNumber(materialTotal(material)) + ' ' + (material.unit || '')"></span>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="form.materials.length === 0"
                                    class="rounded-xl border border-dashed border-slate-300 p-7 text-center">
                                    <x-icon name="package" class="mx-auto h-9 w-9 text-slate-300" />
                                    <p class="mt-2 text-sm font-semibold text-slate-700">
                                        No materials added
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Add the raw materials required to manufacture this product.
                                    </p>
                                    <button type="button" @click="addMaterial()"
                                        class="mt-3 text-sm font-semibold text-purple-700 hover:text-purple-900">
                                        + Add your first material
                                    </button>
                                </div>
                            </div>

                            {{-- BOM EXPLANATION --}}
                            <div x-show="form.materials.length > 0"
                                class="mt-4 rounded-xl border border-purple-100 bg-purple-50/60 p-4">
                                <div class="flex items-start gap-3">
                                    <x-icon name="calculator" class="mt-0.5 h-5 w-5 text-purple-700" />
                                    <div>
                                        <p class="text-sm font-bold text-purple-900">
                                            BOM Calculation
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-purple-700">
                                            Total required quantity = Quantity per product × Production quantity.
                                            These are planning requirements, not inventory deductions.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="border-t border-slate-100"></div>

                        {{-- NOTES --}}
                        <section>
                            <h3 class="mb-3 text-sm font-bold text-slate-900">
                                3. Production Notes
                            </h3>
                            <textarea x-model="form.notes" rows="3" placeholder="Add instructions or additional production details..."
                                class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100"></textarea>
                        </section>

                        {{-- INVENTORY NOTICE --}}
                        <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
                            <div class="flex items-start gap-3">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 text-amber-700" />
                                <div>
                                    <p class="text-sm font-semibold text-amber-800">
                                        Inventory reminder
                                    </p>
                                    <p class="mt-1 text-xs leading-5 text-amber-700">
                                        Creating a production plan does not deduct inventory.
                                        Stock should only be deducted when materials are actually issued or consumed.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- MODAL FOOTER --}}
                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-white px-5 py-4 sm:flex-row sm:justify-end sm:px-7">
                    <button type="button" @click="closeCreateModal()"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Cancel
                    </button>

                    <button type="submit" form="productionPlanForm"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                        <x-icon name="plus" class="h-4 w-4" />
                        Create Production Plan
                    </button>
                </div>
            </div>
        </div>

        {{-- ====================================================== --}}
        {{-- PLAN DETAILS MODAL --}}
        {{-- ====================================================== --}}
        <div x-cloak x-show="showPlanDetails" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
            @click.self="showPlanDetails = false">

            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <template x-if="selectedPlan">
                    <div>
                        <div class="flex items-center justify-between border-b border-slate-100 p-5">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    Production Plan Details
                                </h3>
                                <p class="mt-1 text-sm font-medium text-purple-700" x-text="selectedPlan.id"></p>
                            </div>
                            <button type="button" @click="showPlanDetails = false"
                                class="rounded-lg p-2 text-slate-400 hover:bg-slate-100" aria-label="Close details">
                                <x-icon name="x" class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="space-y-5 p-5">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-400">Product</p>
                                <h4 class="mt-1 text-xl font-bold text-slate-900" x-text="selectedPlan.product"></h4>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Production Quantity</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900"
                                        x-text="formatNumber(selectedPlan.quantity)"></p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Progress</p>
                                    <p class="mt-1 text-lg font-bold text-purple-700"
                                        x-text="safeProgress(selectedPlan.progress) + '%'"></p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Start Date</p>
                                    <p class="mt-1 font-semibold text-slate-800"
                                        x-text="formatDate(selectedPlan.startDate)"></p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Expected Completion</p>
                                    <p class="mt-1 font-semibold text-slate-800"
                                        x-text="formatDate(selectedPlan.expectedDate)"></p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Production Manager</p>
                                    <p class="mt-1 font-semibold text-slate-800"
                                        x-text="selectedPlan.manager || 'Not assigned'"></p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-4">
                                    <p class="text-xs text-slate-400">Status</p>
                                    <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="statusClass(selectedPlan.status)" x-text="selectedPlan.status"></span>
                                </div>
                            </div>

                            {{-- BOM DETAILS --}}
                            <div>
                                <h4 class="font-bold text-slate-900">Required Materials (BOM)</h4>
                                <p class="mt-1 text-xs text-slate-500">
                                    Calculated requirements for the complete production quantity.
                                </p>

                                <div x-show="selectedPlan.materials?.length > 0"
                                    class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-slate-50 text-xs text-slate-500">
                                            <tr>
                                                <th class="px-4 py-3 font-semibold">Material</th>
                                                <th class="px-4 py-3 font-semibold">Per Unit</th>
                                                <th class="px-4 py-3 font-semibold">Total Required</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <template x-for="(material, index) in (selectedPlan.materials || [])"
                                                :key="index">
                                                <tr>
                                                    <td class="px-4 py-3 font-medium text-slate-800"
                                                        x-text="material.name"></td>
                                                    <td class="px-4 py-3 text-slate-600"
                                                        x-text="formatNumber(material.perUnit) + ' ' + material.unit"></td>
                                                    <td class="px-4 py-3 font-semibold text-purple-700"
                                                        x-text="formatNumber(material.required) + ' ' + material.unit">
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>

                                <p x-show="!selectedPlan.materials || selectedPlan.materials.length === 0"
                                    class="mt-3 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                                    No BOM materials defined.
                                </p>
                            </div>

                            <div>
                                <h4 class="font-bold text-slate-900">Production Notes</h4>
                                <p class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600"
                                    x-text="selectedPlan.notes || 'No additional notes.'"></p>
                            </div>

                            <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
                                <p class="text-sm font-semibold text-amber-800">Inventory reminder</p>
                                <p class="mt-1 text-xs leading-5 text-amber-700">
                                    Creating a production plan does not deduct inventory.
                                    Stock should only be deducted when materials are actually issued or consumed.
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-slate-100 p-5">
                            <button type="button" @click="showPlanDetails = false"
                                class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                                Close
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>

    {{-- ALPINE.JS --}}
    <script>
        function productionOverviewPage() {
            return {
                activeTab: 'overview',
                selectedPeriod: 'this-month',

                today: '',

                showCreateModal: false,
                showPlanDetails: false,
                selectedPlan: null,

                planSearch: '',
                planStatusFilter: 'all',

                // Connect these arrays to Laravel data later.
                plans: [],
                chartData: [],

                form: {},

                init() {
                    this.today = this.getLocalToday();
                    this.resetForm();
                },

                // Use local date instead of UTC date.
                getLocalToday() {
                    const date = new Date();
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');

                    return `${year}-${month}-${day}`;
                },

                resetForm() {
                    this.form = {
                        product: '',
                        quantity: 1,
                        manager: '',
                        startDate: '',
                        expectedDate: '',
                        notes: '',
                        materials: [],
                    };
                },

                openCreateModal() {
                    this.resetForm();
                    this.showCreateModal = true;
                },

                closeCreateModal() {
                    this.showCreateModal = false;
                    this.resetForm();
                },

                closeModals() {
                    this.showCreateModal = false;
                    this.showPlanDetails = false;
                    this.resetForm();
                },

                addMaterial() {
                    this.form.materials.push({
                        key: Date.now() + Math.random(),
                        name: '',
                        perUnit: '',
                        unit: '',
                    });
                },

                removeMaterial(index) {
                    this.form.materials.splice(index, 1);
                },

                materialTotal(material) {
                    return Math.max(0, Number(material.perUnit || 0)) *
                        Math.max(0, Number(this.form.quantity || 0));
                },

                createPlan() {
                    if (!this.form.product.trim()) {
                        alert('Please enter a product name.');
                        return;
                    }

                    const quantity = Number(this.form.quantity);

                    if (!Number.isInteger(quantity) || quantity < 1) {
                        alert('Please enter a valid production quantity.');
                        return;
                    }

                    // Start date must be today or later.
                    if (!this.form.startDate || this.form.startDate < this.today) {
                        alert('Start date must be today or a future date.');
                        return;
                    }

                    // Expected date must be on or after the start date.
                    if (!this.form.expectedDate ||
                        this.form.expectedDate < this.form.startDate) {
                        alert('Expected completion date must be on or after the start date.');
                        return;
                    }

                    const materials = this.form.materials.map(material => ({
                        name: String(material.name || '').trim(),
                        perUnit: Number(material.perUnit),
                        unit: String(material.unit || '').trim(),
                        required: this.materialTotal(material),
                    }));

                    if (materials.some(material =>
                            !material.name ||
                            !material.unit ||
                            !Number.isFinite(material.perUnit) ||
                            material.perUnit <= 0
                        )) {
                        alert('Please complete all BOM material details with valid quantities.');
                        return;
                    }

                    const plan = {
                        id: 'PLAN-' + String(this.plans.length + 1).padStart(4, '0'),
                        product: this.form.product.trim(),
                        quantity: quantity,
                        manager: this.form.manager.trim(),
                        startDate: this.form.startDate,
                        expectedDate: this.form.expectedDate,
                        notes: this.form.notes.trim(),
                        materials: materials,
                        progress: 0,
                        status: 'Pending',
                    };

                    this.plans.unshift(plan);

                    this.closeCreateModal();

                    alert('Production plan added to the current page. Database saving is not connected yet.');
                },

                get summary() {
                    return {
                        totalPlans: this.plans.length,
                        inProgress: this.plans.filter(p => p.status === 'In Progress').length,
                        completed: this.plans.filter(p => p.status === 'Completed').length,
                        delayed: this.plans.filter(p => p.status === 'Delayed').length,
                    };
                },

                get statusBreakdown() {
                    const statuses = [{
                            name: 'Completed',
                            color: 'bg-emerald-500'
                        },
                        {
                            name: 'In Progress',
                            color: 'bg-purple-600'
                        },
                        {
                            name: 'Pending',
                            color: 'bg-slate-400'
                        },
                        {
                            name: 'Delayed',
                            color: 'bg-red-500'
                        },
                    ];

                    const total = this.plans.length || 1;

                    return statuses.map(status => {
                        const count = this.plans.filter(
                            plan => plan.status === status.name
                        ).length;

                        return {
                            ...status,
                            count,
                            percentage: Math.round((count / total) * 100),
                        };
                    });
                },

                get filteredPlans() {
                    const search = this.planSearch.trim().toLowerCase();

                    return this.plans.filter(plan => {
                        const matchesSearch =
                            String(plan.id).toLowerCase().includes(search) ||
                            String(plan.product).toLowerCase().includes(search) ||
                            String(plan.manager || '').toLowerCase().includes(search);

                        const matchesStatus =
                            this.planStatusFilter === 'all' ||
                            plan.status === this.planStatusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                get totalActualOutput() {
                    return this.chartData.reduce(
                        (total, month) => total + Number(month.actual || 0), 0
                    );
                },

                get totalTargetOutput() {
                    return this.chartData.reduce(
                        (total, month) => total + Number(month.target || 0), 0
                    );
                },

                get achievementRate() {
                    if (!this.totalTargetOutput) return 0;

                    return Math.round(
                        (this.totalActualOutput / this.totalTargetOutput) * 100
                    );
                },

                get chartMax() {
                    return Math.max(
                        ...this.chartData.flatMap(month => [
                            Number(month.actual || 0),
                            Number(month.target || 0),
                        ]),
                        1
                    );
                },

                chartHeight(value) {
                    return Math.max(0, (Number(value || 0) / this.chartMax) * 100);
                },

                safeProgress(value) {
                    return Math.min(100, Math.max(0, Number(value || 0)));
                },

                statusClass(status) {
                    const classes = {
                        'Pending': 'bg-slate-100 text-slate-600',
                        'In Progress': 'bg-purple-50 text-purple-700',
                        'Completed': 'bg-emerald-50 text-emerald-700',
                        'Delayed': 'bg-red-50 text-red-700',
                    };

                    return classes[status] || 'bg-slate-100 text-slate-600';
                },

                formatNumber(value) {
                    return new Intl.NumberFormat('en-US', {
                        maximumFractionDigits: 3,
                    }).format(Number(value || 0));
                },

                formatDate(value) {
                    if (!value) return '-';

                    const date = new Date(value + 'T00:00:00');

                    if (Number.isNaN(date.getTime())) return '-';

                    return date.toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    });
                },

                viewPlan(plan) {
                    this.selectedPlan = plan;
                    this.showPlanDetails = true;
                },

                exportReport() {
                    const headers = [
                        'Plan ID',
                        'Product',
                        'Quantity',
                        'Progress',
                        'Start Date',
                        'Expected Date',
                        'Status',
                        'Production Manager',
                    ];

                    const rows = this.plans.map(plan => [
                        plan.id,
                        plan.product,
                        plan.quantity,
                        this.safeProgress(plan.progress) + '%',
                        plan.startDate,
                        plan.expectedDate,
                        plan.status,
                        plan.manager || '',
                    ]);

                    const escapeCsv = value =>
                        `"${String(value ?? '').replace(/"/g, '""')}"`;

                    const csv = [
                        headers.map(escapeCsv).join(','),
                        ...rows.map(row => row.map(escapeCsv).join(',')),
                    ].join('\n');

                    const blob = new Blob(
                        ['\uFEFF' + csv], {
                            type: 'text/csv;charset=utf-8;'
                        }
                    );

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'garmenthub-production-overview.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
@endsection
