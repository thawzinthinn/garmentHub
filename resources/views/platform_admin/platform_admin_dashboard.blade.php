@php
    $user = auth()->user();
    $firstName = explode(' ', $user->name ?: $user->email)[0];
    $roleSlug = $roleSlugs[$activeRole->id];

    $overviewStats = [
        [
            'label' => __('Business accounts'),
            'value' => $platformCounts['businesses'] ?? 0,
            'detail' => __('Registered on the platform'),
            'icon' => 'layers',
            'tone' => 'violet',
        ],
        [
            'label' => __('Supplier accounts'),
            'value' => $platformCounts['suppliers'] ?? 0,
            'detail' => __('Supplier profiles'),
            'icon' => 'users',
            'tone' => 'blue',
        ],
        [
            'label' => __('Marketplace listings'),
            'value' => $platformCounts['listings'] ?? 0,
            'detail' => __('Supplier material listings'),
            'icon' => 'check-circle',
            'tone' => 'emerald',
        ],
        [
            'label' => __('Notifications'),
            'value' => $platformCounts['notifications'] ?? 0,
            'detail' => __('Recorded platform notifications'),
            'icon' => 'mail',
            'tone' => 'amber',
        ],
    ];

    $toneClasses = [
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-100',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
    ];
@endphp

<div class="space-y-7">
    {{-- Dashboard header --}}
    <section class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-violet-700">
                {{ now()->format('l, F j, Y') }}
            </p>

            <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                {{ __('Welcome back') }}, {{ $firstName }}
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                {{ __('Here is what is happening across your platform today.') }}
            </p>
        </div>

        <a href="{{ route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'reports-activity-logs',
        ]) }}"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-violet-200 hover:text-violet-700">
            <x-icon name="activity" class="h-4 w-4" />
            {{ __('View platform reports') }}
        </a>
    </section>

    {{-- Platform summary cards --}}
    <section aria-label="{{ __('Platform statistics') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($overviewStats as $stat)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                            {{ number_format((int) $stat['value']) }}
                        </p>
                    </div>

                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $toneClasses[$stat['tone']] }}">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                </div>

                <p class="mt-3 text-xs text-slate-500">
                    {{ $stat['detail'] }}
                </p>
            </article>
        @endforeach
    </section>

    {{-- Recent platform notifications --}}
    <section aria-labelledby="recent-notifications-heading"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h3 id="recent-notifications-heading" class="font-semibold text-slate-900">
                    {{ __('Recent notifications') }}
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    {{ __('Latest notifications across user accounts') }}
                </p>
            </div>

            <span class="rounded-lg bg-violet-50 p-2 text-violet-700">
                <x-icon name="mail" class="h-4 w-4" />
            </span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($platformNotifications as $notification)
                <article class="px-5 py-4">
                    <div class="flex items-start gap-3">
                        <span
                            class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-slate-300' : 'bg-violet-500' }}"></span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                <h4 class="truncate text-sm font-medium text-slate-800">
                                    {{ $notification->title }}
                                </h4>

                                <time class="shrink-0 text-xs text-slate-400"
                                    datetime="{{ \Illuminate\Support\Carbon::parse($notification->created_at)->toIso8601String() }}">
                                    {{ \Illuminate\Support\Carbon::parse($notification->created_at)->diffForHumans() }}
                                </time>
                            </div>

                            <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">
                                {{ $notification->message }}
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                {{ trim($notification->first_name . ' ' . $notification->last_name) ?: __('User') }}

                                @if ($notification->notification_type)
                                    <span class="mx-1">·</span>{{ $notification->notification_type }}
                                @endif
                            </p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="px-5 py-10 text-center">
                    <span
                        class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-50 text-slate-400">
                        <x-icon name="mail" class="h-5 w-5" />
                    </span>

                    <p class="mt-3 text-sm font-medium text-slate-700">
                        {{ __('No notifications yet') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ __('New platform notifications will appear here.') }}
                    </p>
                </div>
            @endforelse
        </div>

        <a href="{{ route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'reports-activity-logs',
        ]) }}"
            class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-sm font-semibold text-violet-700 transition hover:bg-slate-50">
            {{ __('View reports and notification history') }}
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </section>
</div>
