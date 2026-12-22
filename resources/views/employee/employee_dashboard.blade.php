@php
    $employeeDashboard = $employeeDashboard ?? [
        'plans' => [],
        'active_plan_count' => 0,
        'completed_output' => 0,
        'monthly_output' => [],
        'materials' => [],
        'low_stock_materials' => [],
        'received_transfers' => [],
    ];
    $monthlyOutputByMonth = collect($employeeDashboard['monthly_output'])->keyBy('month');
    $finishedGoodsChart = collect(range(1, 12))->map(function (int $month) use ($monthlyOutputByMonth): array {
        $label = \Illuminate\Support\Carbon::create((int) now()->year, $month, 1)->format('M');

        return [
            'month' => $label,
            'actual' => (int) ($monthlyOutputByMonth->get($label)['actual'] ?? 0),
        ];
    })->all();
    $chartMaxOutput = max(1, ...array_column($finishedGoodsChart, 'actual'));
    $chartPoints = [];
    foreach ($finishedGoodsChart as $index => $month) {
        $chartPoints[] = [
            'x' => round(48 + ($index * (560 / 11)), 1),
            'y' => round(166 - (($month['actual'] / $chartMaxOutput) * 136), 1),
            'month' => $month['month'],
            'actual' => $month['actual'],
        ];
    }
    $chartPointList = implode(' ', array_map(
        fn (array $point): string => $point['x'] . ',' . $point['y'],
        $chartPoints
    ));
    $chartAreaPoints = '48,166 ' . $chartPointList . ' 608,166';

    $moduleUrl = fn(string $module) => route('role.module', [
        'roleSlug' => $roleSlugs[$activeRole->id],
        'module' => $module,
    ]);
@endphp

<div class="space-y-6">
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Your production at a glance') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Live totals from your assigned plans and business inventory.') }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @can('view production tasks')
                <a href="{{ $moduleUrl('production-tasks') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <x-icon name="clipboard-list" class="h-5 w-5" />
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-400 transition group-hover:text-blue-600" />
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Active production plans') }}</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($employeeDashboard['active_plan_count']) }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ __('Assigned to you') }}</p>
                </a>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <x-icon name="package-check" class="h-5 w-5" />
                        </span>
                        <span class="text-xs font-medium text-slate-400">{{ __('All time') }}</span>
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Units produced') }}</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($employeeDashboard['completed_output']) }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ __('Recorded from your production plans') }}</p>
                </article>
            @endcan

            @can('view raw materials')
                <a href="{{ $moduleUrl('raw-materials') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                            <x-icon name="layers" class="h-5 w-5" />
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-400 transition group-hover:text-indigo-600" />
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Raw material items') }}</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format(count($employeeDashboard['materials'])) }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ __('Available in your business inventory') }}</p>
                </a>
            @endcan

            @can('view goods receiving')
                <a href="{{ route('role.goods-receiving.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <x-icon name="package-check" class="h-5 w-5" />
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-400 transition group-hover:text-emerald-600" />
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Goods received') }}</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format(count($employeeDashboard['received_transfers'])) }}</p>
                    @if (! empty($employeeDashboard['received_transfers']))
                        <p class="mt-1 truncate text-xs text-slate-400">
                            {{ $employeeDashboard['received_transfers'][0]['supplier'] }}
                            · {{ $employeeDashboard['received_transfers'][0]['reference'] }}
                        </p>
                    @else
                        <p class="mt-1 text-xs text-slate-400">{{ __('No receipts recorded yet') }}</p>
                    @endif
                </a>
            @endcan

            @can('view low stock alerts')
                <a href="{{ route('role.employee-low-stock-alerts.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <x-icon name="triangle-alert" class="h-5 w-5" />
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-400 transition group-hover:text-amber-600" />
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Low stock alerts') }}</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format(count($employeeDashboard['low_stock_materials'])) }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ __('Materials needing attention') }}</p>
                </a>
            @endcan
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-2">
        @can('view low stock alerts')
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ __('Inventory needing attention') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Stock levels and assigned plan needs.') }}</p>
                    </div>
                    <a href="{{ route('role.employee-low-stock-alerts.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                        class="shrink-0 text-sm font-semibold text-blue-700 hover:text-blue-800">
                        {{ __('View all') }}
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse (array_slice($employeeDashboard['low_stock_materials'], 0, 4) as $material)
                        <div class="flex items-center justify-between gap-4 px-5 py-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $material['name'] }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ __('Plan shortage') }}:
                                    {{ $material['plan_shortage'] > 0 ? number_format($material['plan_shortage'], 2) . ' ' . $material['unit'] : __('None') }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-semibold tabular-nums {{ $material['total_stock'] <= 0 ? 'text-rose-700' : 'text-amber-700' }}">
                                    {{ number_format($material['total_stock'], 2) }} {{ $material['unit'] }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">{{ __('Available') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-9 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                                <x-icon name="check" class="h-5 w-5" />
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-800">{{ __('Inventory is in good shape') }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ __('No low stock or plan shortages found.') }}</p>
                        </div>
                    @endforelse
                </div>
            </section>
        @endcan

        @can('view production tasks')
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ __('My production plans') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Recent assignments and completion progress.') }}</p>
                    </div>
                    <a href="{{ $moduleUrl('production-tasks') }}"
                        class="shrink-0 text-sm font-semibold text-blue-700 hover:text-blue-800">
                        {{ __('View all') }}
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse (array_slice($employeeDashboard['plans'], 0, 4) as $plan)
                        <div class="px-5 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $plan['product_name'] }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $plan['plan_number'] }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold capitalize text-blue-700">
                                    {{ str_replace('_', ' ', $plan['status']) }}
                                </span>
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-blue-600" style="width: {{ min(100, max(0, (int) $plan['progress'])) }}%"></div>
                                </div>
                                <span class="w-10 text-right text-xs font-semibold tabular-nums text-slate-600">{{ $plan['progress'] }}%</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-9 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                                <x-icon name="clipboard-list" class="h-5 w-5" />
                            </span>
                            <p class="mt-3 text-sm font-semibold text-slate-800">{{ __('No production plans assigned') }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ __('New plans from your business will appear here.') }}</p>
                        </div>
                    @endforelse
                </div>
            </section>
        @endcan

        @can('view production tasks')
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <x-icon name="chart-column" class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 class="font-semibold text-slate-900">{{ __('Finished goods production') }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Monthly output for :year', ['year' => now()->year]) }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ number_format(array_sum(array_column($finishedGoodsChart, 'actual'))) }} {{ __('units') }}
                    </span>
                </div>

                @if (array_sum(array_column($finishedGoodsChart, 'actual')) > 0)
                    <div class="px-4 pb-4 pt-3 sm:px-5">
                        <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                            <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                            {{ __('Actual output') }}
                        </div>
                        <svg viewBox="0 0 640 210" class="h-56 w-full" role="img"
                            aria-label="{{ __('Monthly finished goods production') }}">
                            <defs>
                                <linearGradient id="finished-goods-fill" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="#2563eb" stop-opacity=".18" />
                                    <stop offset="100%" stop-color="#2563eb" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <line x1="48" y1="30" x2="608" y2="30" stroke="#e2e8f0" stroke-dasharray="4 5" />
                            <line x1="48" y1="98" x2="608" y2="98" stroke="#e2e8f0" stroke-dasharray="4 5" />
                            <line x1="48" y1="166" x2="608" y2="166" stroke="#cbd5e1" />
                            <text x="40" y="34" text-anchor="end" class="fill-slate-400" font-size="11">{{ number_format($chartMaxOutput) }}</text>
                            <text x="40" y="102" text-anchor="end" class="fill-slate-400" font-size="11">{{ number_format($chartMaxOutput / 2) }}</text>
                            <text x="40" y="170" text-anchor="end" class="fill-slate-400" font-size="11">0</text>
                            <polygon points="{{ $chartAreaPoints }}" fill="url(#finished-goods-fill)" />
                            <polyline points="{{ $chartPointList }}" fill="none" stroke="#2563eb" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                            @foreach ($chartPoints as $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="3.5" fill="#fff"
                                    stroke="#2563eb" stroke-width="2">
                                    <title>{{ $point['month'] }}: {{ number_format($point['actual']) }} {{ __('units') }}</title>
                                </circle>
                                <text x="{{ $point['x'] }}" y="194" text-anchor="middle" class="fill-slate-400"
                                    font-size="10">{{ $point['month'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                @else
                    <div class="flex min-h-56 flex-col items-center justify-center px-5 text-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-50 text-slate-400">
                            <x-icon name="chart-column" class="h-5 w-5" />
                        </span>
                        <p class="mt-3 text-sm font-semibold text-slate-800">{{ __('No finished goods output yet') }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Recorded production output will appear here.') }}</p>
                    </div>
                @endif
            </section>
        @endcan
    </div>

</div>
