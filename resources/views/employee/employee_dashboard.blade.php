@php
    $firstName = explode(' ', auth()->user()->name)[0];
    $moduleUrl = fn (string $module) => route('role.module', [
        'roleSlug' => $roleSlugs[$activeRole->id],
        'module' => $module,
    ]);

    $days = [
        ['day' => 'Mon', 'value' => 62],
        ['day' => 'Tue', 'value' => 71],
        ['day' => 'Wed', 'value' => 68],
        ['day' => 'Thu', 'value' => 78],
        ['day' => 'Fri', 'value' => 74],
        ['day' => 'Sat', 'value' => 58],
        ['day' => 'Sun', 'value' => 45],
    ];

    $orders = [
        ['id' => 'PO-001', 'product' => 'Winter Jacket', 'target' => 500, 'progress' => 90, 'status' => 'On Going'],
        ['id' => 'PO-002', 'product' => 'Coat Jacket', 'target' => 400, 'progress' => 70, 'status' => 'On Going'],
        ['id' => 'PO-003', 'product' => 'Hoodie', 'target' => 300, 'progress' => 0, 'status' => 'Pending'],
    ];

    $activities = [
        ['time' => '2:30 PM', 'title' => 'Production Progress Updated', 'detail' => 'PO-001 • 500 / 500 pcs', 'status' => 'Completed', 'tone' => 'emerald'],
        ['time' => '11:45 AM', 'title' => 'Quality Check Passed', 'detail' => 'PO-002 • 400 pcs', 'status' => 'Passed', 'tone' => 'emerald'],
        ['time' => '10:20 AM', 'title' => 'Material Usage Recorded', 'detail' => 'Cotton Fabric • 50 m', 'status' => 'Updated', 'tone' => 'violet'],
        ['time' => '09:15 AM', 'title' => 'New Production Order Created', 'detail' => 'PO-003 • 300 pcs', 'status' => 'New', 'tone' => 'slate'],
    ];

    $statusClasses = [
        'On Going' => 'bg-violet-50 text-violet-700 ring-violet-100',
        'Pending' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'Completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'Passed' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'Updated' => 'bg-violet-50 text-violet-700 ring-violet-100',
        'New' => 'bg-slate-50 text-slate-600 ring-slate-200',
    ];
@endphp

<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Welcome') }}, {{ $firstName }}!
                </h1>
                <p class="mt-2 text-sm text-slate-500">{{ __("Here's your production overview for today.") }}</p>
            </div>
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ __('Production Manager') }}</span>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @can('view production progress')
                <a href="{{ $moduleUrl('production-progress') }}" class="inline-flex items-center gap-2 rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    {{ __('Update progress') }}
                </a>
            @endcan
            @can('record material usage')
                <a href="{{ $moduleUrl('material-usage') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    {{ __('Record material') }}
                </a>
            @endcan
            @can('submit daily reports')
                <a href="{{ $moduleUrl('daily-reports') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    {{ __('Submit daily report') }}
                </a>
            @endcan
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @can('view production tasks')
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Active Production Orders') }}</p>
                    <x-icon name="activity" class="h-5 w-5 text-indigo-500" />
                </div>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">2</p>
            </article>
        @endcan
        @can('view production progress')
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Overall Progress') }}</p>
                    <x-icon name="activity" class="h-5 w-5 text-emerald-500" />
                </div>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">78%</p>
                <div class="mt-3 h-1.5 rounded-full bg-slate-100">
                    <div class="h-1.5 rounded-full bg-emerald-500" style="width: 78%"></div>
                </div>
            </article>
        @endcan
        @can('view production progress')
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Finished Today') }}</p>
                    <x-icon name="check-circle" class="h-5 w-5 text-violet-500" />
                </div>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">1,250</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('pcs') }}</p>
            </article>
        @endcan
        @can('view quality control')
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Defective Items') }}</p>
                    <x-icon name="shield" class="h-5 w-5 text-rose-500" />
                </div>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">25</p>
                <p class="mt-1 text-xs text-slate-500">{{ __('needs review') }}</p>
            </article>
        @endcan
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(18rem,0.85fr)]">
        @can('view production progress')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="production-progress-heading">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="h-8 w-1 rounded-full bg-indigo-600"></span>
                        <div>
                            <h2 id="production-progress-heading" class="text-sm font-semibold text-slate-900">{{ __('Production Progress Overview') }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ __('Output across the last seven days') }}</p>
                        </div>
                    </div>
                    <a href="{{ $moduleUrl('production-progress') }}" class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">{{ __('View details') }} →</a>
                </div>

                <div class="mt-8 flex h-52 items-end gap-3">
                    @foreach ($days as $day)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-medium text-indigo-700">{{ $day['value'] }}%</span>
                            <div class="w-full max-w-10 rounded-t-md bg-gradient-to-t from-indigo-600 to-violet-400" style="height: {{ $day['value'] }}%"></div>
                            <span class="text-[11px] text-slate-500">{{ $day['day'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endcan

        @can('view production progress')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-semibold text-slate-900">{{ __('Today at a glance') }}</h2>
                <div class="mt-5 flex items-center gap-4">
                    <div class="relative flex h-24 w-24 items-center justify-center rounded-full" style="background: conic-gradient(#4f46e5 78%, #e2e8f0 0);">
                        <div class="flex h-16 w-16 flex-col items-center justify-center rounded-full bg-white">
                            <span class="text-lg font-semibold text-slate-900">78%</span>
                            <span class="text-[9px] uppercase tracking-wider text-slate-400">{{ __('Progress') }}</span>
                        </div>
                    </div>
                    <div class="space-y-2 text-sm">
                        <p class="flex items-center justify-between gap-6"><span class="text-slate-500">{{ __('Done') }}</span><span class="font-semibold text-slate-900">1,250 pcs</span></p>
                        <p class="flex items-center justify-between gap-6"><span class="text-slate-500">{{ __('Remaining') }}</span><span class="font-semibold text-slate-900">350 pcs</span></p>
                        <p class="flex items-center justify-between gap-6"><span class="text-slate-500">{{ __('Target') }}</span><span class="font-semibold text-slate-900">1,600 pcs</span></p>
                    </div>
                </div>
            </section>
        @endcan
    </div>

    @can('view production tasks')
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="todays-orders-heading">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-indigo-600"></span>
                    <div>
                        <h2 id="todays-orders-heading" class="text-sm font-semibold text-slate-900">{{ __("Today's Production Orders") }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('Track target quantity and progress') }}</p>
                    </div>
                </div>
                <a href="{{ $moduleUrl('production-tasks') }}" class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">{{ __('View all') }} →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[38rem] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3 font-semibold sm:px-6">{{ __('Order #') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Product') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Target Qty') }}</th>
                            <th class="px-5 py-3 font-semibold">{{ __('Progress') }}</th>
                            <th class="px-5 py-3 text-right font-semibold sm:px-6">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 text-sm font-medium text-slate-900 sm:px-6">{{ $order['id'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-700">{{ $order['product'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-700">{{ number_format($order['target']) }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-24 rounded-full bg-slate-100">
                                            <div class="h-1.5 rounded-full bg-indigo-500" style="width: {{ $order['progress'] }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-700">{{ $order['progress'] }}%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right sm:px-6">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $statusClasses[$order['status']] }}">{{ __($order['status']) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endcan

    <div class="grid gap-6 lg:grid-cols-2">
        @canany(['view production tasks', 'view production progress', 'record material usage', 'view quality control', 'submit daily reports'])
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-sm font-semibold text-slate-900">{{ __('Recent Activities') }}</h2>
                    <a href="{{ $moduleUrl('daily-reports') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">{{ __('View all') }} →</a>
                </div>

                <ul class="mt-5 space-y-4">
                    @foreach ($activities as $activity)
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-indigo-500"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-medium text-slate-900">{{ __($activity['title']) }}</p>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-medium ring-1 {{ $statusClasses[$activity['status']] }}">{{ __($activity['status']) }}</span>
                                </div>
                                <p class="text-xs text-slate-500">{{ $activity['detail'] }}</p>
                            </div>
                            <span class="shrink-0 text-[11px] text-slate-400">{{ $activity['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endcanany

        @canany(['view production tasks', 'view production progress', 'record material usage', 'view quality control', 'submit daily reports'])
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-semibold text-slate-900">{{ __('Quick Actions') }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ __('Common production tasks') }}</p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    @can('view production progress')
                        <a href="{{ $moduleUrl('production-progress') }}" class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                            <x-icon name="activity" class="h-5 w-5 text-indigo-500" />
                            <p class="mt-2 text-sm font-semibold text-slate-800">{{ __('Production Progress') }}</p>
                        </a>
                    @endcan
                    @can('record material usage')
                        <a href="{{ $moduleUrl('material-usage') }}" class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                            <x-icon name="layers" class="h-5 w-5 text-violet-500" />
                            <p class="mt-2 text-sm font-semibold text-slate-800">{{ __('Material Usage') }}</p>
                        </a>
                    @endcan
                    @can('submit daily reports')
                        <a href="{{ $moduleUrl('daily-reports') }}" class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                            <x-icon name="mail" class="h-5 w-5 text-emerald-500" />
                            <p class="mt-2 text-sm font-semibold text-slate-800">{{ __('Daily Report') }}</p>
                        </a>
                    @endcan
                    @can('view quality control')
                        <a href="{{ $moduleUrl('quality-control') }}" class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                            <x-icon name="shield" class="h-5 w-5 text-amber-500" />
                            <p class="mt-2 text-sm font-semibold text-slate-800">{{ __('Quality Control') }}</p>
                        </a>
                    @endcan
                    @can('view production tasks')
                        <a href="{{ $moduleUrl('production-tasks') }}" class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                            <x-icon name="layout-dashboard" class="h-5 w-5 text-slate-500" />
                            <p class="mt-2 text-sm font-semibold text-slate-800">{{ __('View Production') }}</p>
                        </a>
                    @endcan
                </div>
            </section>
        @endcanany
    </div>
</div>
