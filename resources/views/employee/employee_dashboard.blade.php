@php
    $firstName = explode(' ', auth()->user()->name)[0];

    $moduleUrl = fn(string $module) => route('role.module', [
        'roleSlug' => $roleSlugs[$activeRole->id],
        'module' => $module,
    ]);
@endphp

<div class="space-y-6">

    {{-- ========================================== --}}
    {{-- WELCOME SECTION --}}
    {{-- ========================================== --}}

    <section class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-violet-50"></div>
        <div class="absolute -right-4 -bottom-24 h-48 w-48 rounded-full bg-indigo-50"></div>

        <div class="relative flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-violet-600">
                    {{ now()->format('l, F j, Y') }}
                </p>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Welcome') }}, {{ $firstName }}!
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                    {{ __('Manage your production activities, monitor inventory, and keep your business operations on track.') }}
                </p>

                <div class="mt-5 flex flex-wrap gap-3">
                    @can('view production tasks')
                        <a href="{{ $moduleUrl('production-tasks') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700">
                            <x-icon name="calendar-days" class="h-4 w-4" />
                            {{ __('View Production Tasks') }}
                        </a>
                    @endcan

                    @can('submit daily reports')
                        <a href="{{ $moduleUrl('daily-reports') }}"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <x-icon name="file-text" class="h-4 w-4" />
                            {{ __('Daily Reports') }}
                        </a>
                    @endcan
                </div>
            </div>

            <div class="relative hidden h-24 w-24 items-center justify-center rounded-2xl bg-violet-50 sm:flex">
                <x-icon name="factory" class="h-12 w-12 text-violet-600" />
            </div>
        </div>
    </section>


    {{-- ========================================== --}}
    {{-- PRODUCTION SUMMARY --}}
    {{-- ========================================== --}}

    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">
                    {{ __('Production Overview') }}
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ __('A quick summary of your production operations') }}
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            @can('view production tasks')
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50">
                            <x-icon name="clipboard-list" class="h-5 w-5 text-violet-600" />
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            {{ __('Production') }}
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-slate-500">
                        {{ __('Active Production Orders') }}
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-slate-900">—</p>

                    <a href="{{ $moduleUrl('production-tasks') }}"
                        class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-700">
                        {{ __('View production tasks') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </article>
            @endcan

            @can('view raw materials')
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <x-icon name="layers" class="h-5 w-5 text-blue-600" />
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            {{ __('Inventory') }}
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-slate-500">
                        {{ __('Raw Material Items') }}
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-slate-900">—</p>

                    <a href="{{ $moduleUrl('raw-materials') }}"
                        class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-700">
                        {{ __('View raw materials') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </article>
            @endcan

            @can('view finished goods')
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                            <x-icon name="package-check" class="h-5 w-5 text-emerald-600" />
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            {{ __('Inventory') }}
                        </span>
                    </div>

                    <p class="mt-4 text-sm font-medium text-slate-500">
                        {{ __('Finished Goods') }}
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-slate-900">—</p>

                    <a href="{{ $moduleUrl('finished-goods') }}"
                        class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-700">
                        {{ __('View finished goods') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </article>
            @endcan

        </div>
    </section>


    {{-- ========================================== --}}
    {{-- PRODUCTION AND INVENTORY WORKSPACE --}}
    {{-- ========================================== --}}

    <div class="grid gap-6 xl:grid-cols-2">

        {{-- Production Tasks --}}
        @can('view production tasks')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50">
                            <x-icon name="calendar-check" class="h-5 w-5 text-violet-600" />
                        </div>

                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">
                                {{ __('Production Tasks') }}
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ __('Monitor production planning and tasks') }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ $moduleUrl('production-tasks') }}"
                        class="text-xs font-semibold text-violet-600 hover:text-violet-700">
                        {{ __('View all') }} →
                    </a>
                </div>

                <div class="mt-6 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-9 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white shadow-sm">
                        <x-icon name="clipboard-list" class="h-6 w-6 text-slate-400" />
                    </div>

                    <h3 class="mt-3 text-sm font-semibold text-slate-700">
                        {{ __('No production tasks available') }}
                    </h3>

                    <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">
                        {{ __('Production tasks will appear here when they are assigned to your business.') }}
                    </p>
                </div>
            </section>
        @endcan


        {{-- Inventory Alerts --}}
        @can('view low stock alerts')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50">
                            <x-icon name="triangle-alert" class="h-5 w-5 text-amber-600" />
                        </div>

                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">
                                {{ __('Low Stock Alerts') }}
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ __('Monitor materials that need replenishment') }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ $moduleUrl('production-manager-low-stock-alerts') }}"
                        class="text-xs font-semibold text-violet-600 hover:text-violet-700">
                        {{ __('View all') }} →
                    </a>
                </div>

                <div class="mt-6 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-9 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white shadow-sm">
                        <x-icon name="package-search" class="h-6 w-6 text-slate-400" />
                    </div>

                    <h3 class="mt-3 text-sm font-semibold text-slate-700">
                        {{ __('No stock alerts available') }}
                    </h3>

                    <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">
                        {{ __('Materials requiring replenishment will appear here.') }}
                    </p>
                </div>
            </section>
        @endcan

    </div>


    {{-- ========================================== --}}
    {{-- INVENTORY MANAGEMENT SHORTCUTS --}}
    {{-- ========================================== --}}

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-slate-900">
                {{ __('Inventory Management') }}
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                {{ __('Access your inventory operations and records') }}
            </p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

            @can('view stock movements')
                <a href="{{ $moduleUrl('stock-movements') }}"
                    class="group flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-200 hover:bg-violet-50/50">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50">
                        <x-icon name="arrow-left-right" class="h-5 w-5 text-blue-600" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ __('Stock Movements') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ __('Track stock changes') }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="h-4 w-4 text-slate-400 transition group-hover:translate-x-0.5" />
                </a>
            @endcan

            @can('view purchase orders')
                <a href="{{ $moduleUrl('inventory-purchase-orders') }}"
                    class="group flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-200 hover:bg-violet-50/50">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-violet-50">
                        <x-icon name="shopping-cart" class="h-5 w-5 text-violet-600" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ __('Purchase Orders') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ __('View purchase orders') }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="h-4 w-4 text-slate-400 transition group-hover:translate-x-0.5" />
                </a>
            @endcan

            @can('view goods receiving')
                <a href="{{ $moduleUrl('goods-receiving') }}"
                    class="group flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-200 hover:bg-violet-50/50">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50">
                        <x-icon name="package-check" class="h-5 w-5 text-emerald-600" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ __('Goods Receiving') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ __('Record received materials') }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="h-4 w-4 text-slate-400 transition group-hover:translate-x-0.5" />
                </a>
            @endcan

            @can('view inventory reports')
                <a href="{{ $moduleUrl('production-manager-inventory-reports') }}"
                    class="group flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-violet-200 hover:bg-violet-50/50">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50">
                        <x-icon name="chart-column" class="h-5 w-5 text-indigo-600" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ __('Inventory Reports') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ __('Review inventory reports') }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="h-4 w-4 text-slate-400 transition group-hover:translate-x-0.5" />
                </a>
            @endcan

        </div>
    </section>


    {{-- ========================================== --}}
    {{-- RECENT ACTIVITIES --}}
    {{-- ========================================== --}}

    @can('submit daily reports')
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">
                        {{ __('Recent Activities') }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ __('Stay updated with your production activities') }}
                    </p>
                </div>

                <a href="{{ $moduleUrl('daily-reports') }}"
                    class="text-xs font-semibold text-violet-600 hover:text-violet-700">
                    {{ __('Daily Reports') }} →
                </a>
            </div>

            <div class="mt-5 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-9 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white shadow-sm">
                    <x-icon name="history" class="h-6 w-6 text-slate-400" />
                </div>

                <h3 class="mt-3 text-sm font-semibold text-slate-700">
                    {{ __('No recent activities') }}
                </h3>

                <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">
                    {{ __('Your recent production updates and activities will appear here.') }}
                </p>
            </div>
        </section>
    @endcan

</div>
