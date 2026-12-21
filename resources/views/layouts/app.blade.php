<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Workspace')) - {{ config('app.name', 'Workspace') }}</title>
    <script>
        (function () {
            const dark = localStorage.getItem('theme') === 'dark';
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', dark);
        }());
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('rbac-logo.png') }}?v=1">
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div
        x-data="{ sidebarOpen: false, sidebarCollapsed: false, userMenuOpen: false, notificationsOpen: false }"
        x-init="sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true'"
        @keydown.escape.window="sidebarOpen = false; userMenuOpen = false; notificationsOpen = false"
        class="min-h-screen"
    >
        <a href="#main-content" class="sr-only z-50 rounded-md bg-white px-3 py-2 text-sm font-medium text-indigo-700 focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:ring-2 focus:ring-indigo-500">
            Skip to content
        </a>
        @include('layouts.navigation')

        <div @class([
            'min-h-screen transition-[padding] duration-200',
            'lg:pl-64' => ($employeeApprovalStatus ?? null) !== 'removed',
        ]) :class="{ 'lg:pl-[5.5rem]': sidebarCollapsed && {{ ($employeeApprovalStatus ?? null) === 'removed' ? 'false' : 'true' }} }">
            @php
                $isBusinessOwnerContext = request()->route('roleSlug') === 'business-owner'
                    || (($activeRole ?? null) && ($roleSlugs[$activeRole->id] ?? null) === 'business-owner');
                $activeRoleSlug = (($activeRole ?? null) && isset($roleSlugs[$activeRole->id]))
                    ? $roleSlugs[$activeRole->id]
                    : request()->route('roleSlug');
                $isEmployeeContext = (is_string($activeRoleSlug)
                        && (\Illuminate\Support\Str::startsWith($activeRoleSlug, 'employee')
                            || \Illuminate\Support\Str::startsWith($activeRoleSlug, 'employer')))
                    || (auth()->user() && auth()->user()->account_type === 'employee');
                $breadcrumbRoleLabel = $isEmployeeContext
                    ? __('Employee')
                    : (($activeRole ?? null) ? \Illuminate\Support\Str::headline($activeRole->name) : null);
                $breadcrumbCurrentLabel = trim($__env->yieldContent('hidePageTitleAndDescription')) === 'true'
                    ? __('Dashboard')
                    : html_entity_decode(trim($__env->yieldContent('title', 'Dashboard')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($isEmployeeContext && request()->routeIs('role.dashboard')) {
                    $breadcrumbCurrentLabel = __('Dashboards');
                } elseif ($isEmployeeContext
                    && request()->routeIs('role.module')
                    && request()->route('module') === 'production-tasks') {
                    $breadcrumbCurrentLabel = __('Production Plans');
                } elseif ($isEmployeeContext && request()->routeIs('role.goods-receiving.*')) {
                    $breadcrumbCurrentLabel = __('Goods Receiving');
                } elseif (request()->routeIs('role.raw-materials.*')) {
                    $breadcrumbCurrentLabel = 'Raw Materials & Stock';
                }
                $hidePageTitleAndDescription = $isBusinessOwnerContext
                    || trim($__env->yieldContent('hidePageTitleAndDescription')) === 'true'
                    || ($isEmployeeContext
                        && request()->routeIs('role.module')
                        && request()->route('module') === 'production-tasks')
                    || ($isEmployeeContext && request()->routeIs('role.employee-wages.*'));
                $hidePageHeading = $hidePageTitleAndDescription
                    || trim($__env->yieldContent('hidePageHeading')) === 'true'
                    || ($isEmployeeContext && (
                        request()->routeIs(
                            'role.raw-materials.*',
                            'role.finished-goods.*',
                            'role.goods-receiving.*',
                            'role.replacement-deliveries.*',
                            'role.employee-low-stock-alerts.*'
                        )
                        || (request()->routeIs('role.module') && request()->route('module') === 'finished-goods')
                    ));
            @endphp
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur">
                <div class="flex min-h-[4.5rem] items-center gap-4 px-4 sm:px-6 lg:px-8">
                    @unless (($employeeApprovalStatus ?? null) === 'removed')
                    <button
                        type="button"
                        @click="if (window.innerWidth < 1024) { sidebarOpen = !sidebarOpen } else { sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('sidebar-collapsed', sidebarCollapsed) }"
                        class="icon-button"
                        aria-label="Toggle navigation"
                        :aria-expanded="window.matchMedia('(min-width: 1024px)').matches ? !sidebarCollapsed : sidebarOpen"
                    >
                        <x-icon name="panel-left" class="h-5 w-5" />
                    </button>
                    @endunless

                    <div class="min-w-0 flex-1">
                        <nav aria-label="Breadcrumb"
                            class="hidden {{ $hidePageTitleAndDescription ? 'text-base font-bold' : 'text-sm font-bold' }} text-slate-500 no-underline sm:block">
                            @if ($breadcrumbRoleLabel)
                                <a href="{{ route('role.dashboard', ['roleSlug' => $activeRoleSlug]) }}" class="no-underline hover:text-slate-800">{{ $breadcrumbRoleLabel }}</a>
                            @elseif (auth()->user()->can('access-admin-dashboard'))
                                <a href="{{ route('dashboard') }}" class="no-underline hover:text-slate-800">Admin workspace</a>
                            @else
                                <a href="{{ route('home') }}" class="no-underline hover:text-slate-800">Home</a>
                            @endcan
                            <span class="mx-1.5 text-slate-300">/</span>
                            <span class="text-slate-700">{{ $breadcrumbCurrentLabel }}</span>
                        </nav>
                        @if (!$hidePageHeading)
                            <div class="flex items-center gap-3">
                                @hasSection('title')
                                    <h1 class="truncate text-base font-semibold tracking-tight text-slate-900 sm:text-lg">@yield('title')</h1>
                                @elseif(isset($header))
                                    <div class="truncate text-base font-semibold tracking-tight text-slate-900 sm:text-lg">{{ $header }}</div>
                                @else
                                    <h1 class="truncate text-base font-semibold tracking-tight text-slate-900 sm:text-lg">Dashboard</h1>
                                @endif
                                @hasSection('description')
                                    <span class="hidden h-4 border-l border-slate-200 sm:block"></span>
                                    <p class="hidden truncate text-sm text-slate-500 md:block">@yield('description')</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <button type="button" class="icon-button" x-data="{ dark: document.documentElement.dataset.theme === 'dark' }"
                        @click="dark = !dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
                        :aria-label="dark ? 'Switch to light theme' : 'Switch to dark theme'">
                        <x-icon name="sun" class="h-5 w-5" x-show="dark" />
                        <x-icon name="moon" class="h-5 w-5" x-show="!dark" />
                    </button>

                        <div class="relative" @click.outside="notificationsOpen = false">
                            <button type="button"
                                class="icon-button relative"
                                @click="notificationsOpen = !notificationsOpen; userMenuOpen = false"
                                :aria-expanded="notificationsOpen"
                                aria-haspopup="true"
                                aria-label="Notifications{{ ($unreadNotificationCount ?? 0) > 0 ? ', ' . $unreadNotificationCount . ' unread' : '' }}"
                                title="Notifications">
                                <x-icon name="bell" class="h-5 w-5" />
                                @if (($unreadNotificationCount ?? 0) > 0)
                                    <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-semibold leading-none text-white ring-2 ring-white">
                                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                    </span>
                                @endif
                            </button>

                            <div x-cloak x-show="notificationsOpen" x-transition.origin.top.right
                                style="width: min(20rem, calc(100vw - 2rem)); max-width: 20rem;"
                                class="fixed right-4 top-[4.75rem] z-50 min-w-0 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xl shadow-slate-900/10"
                                role="menu" aria-label="Recent notifications">
                                <div class="px-5 pb-2 pt-5">
                                    <h2 class="text-base font-semibold text-slate-900">Notifications</h2>
                                </div>

                                <div class="max-h-[30rem] overflow-y-auto px-2 pb-2">
                                    @forelse (($recentNotifications ?? collect()) as $notification)
                                        @php($notificationSavedAt = \Illuminate\Support\Carbon::parse($notification->created_at, 'UTC')->timezone('Asia/Yangon'))
                                        <a href="{{ route('notifications.index') }}" role="menuitem"
                                            @click="notificationsOpen = false"
                                            @class([
                                                'group flex gap-3 rounded-2xl px-3 py-4 transition hover:bg-slate-50',
                                                'bg-[#F5F8FF]/70 hover:bg-[#EEF4FF]' => ! $notification->read_at,
                                            ])>
                                            <span class="relative mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ in_array($notification->related_type, ['supplier_payment_received', 'supplier_payment_confirmation', 'business_goods_receipt', 'employer_goods_receiving']) ? 'bg-emerald-50 text-emerald-700' : (in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']) ? 'bg-amber-50 text-amber-700' : 'bg-[#EAF2FF] text-[#005BFF]') }}">
                                                @if (in_array($notification->related_type, ['supplier_payment_received', 'supplier_payment_confirmation']))
                                                    <x-icon name="wallet" class="h-5 w-5" />
                                                @elseif (in_array($notification->related_type, ['supplier_material_request', 'business_rfq_response', 'business_rfq_decline']))
                                                    <x-icon name="mail" class="h-5 w-5" />
                                                @elseif (in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']))
                                                    <x-icon name="alert-triangle" class="h-5 w-5" />
                                                @elseif (in_array($notification->related_type, ['business_goods_receipt', 'employer_goods_receiving']))
                                                    <x-icon name="check-circle" class="h-5 w-5" />
                                                @else
                                                    <x-icon name="bell" class="h-5 w-5" />
                                                @endif
                                                @unless ($notification->read_at)
                                                    <span class="absolute right-0 top-0 h-3 w-3 rounded-full border-2 border-white bg-[#005BFF]" aria-label="Unread"></span>
                                                @endunless
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="line-clamp-2 text-sm leading-5 text-slate-600"><span class="font-semibold text-slate-900">{{ $notification->title }}</span> {{ $notification->message }}</span>
                                                <time class="mt-1.5 block text-xs text-slate-400" datetime="{{ $notificationSavedAt->toIso8601String() }}">{{ $notificationSavedAt->diffForHumans() }}</time>
                                            </span>
                                        </a>
                                    @empty
                                        <p class="px-3 py-8 text-center text-sm text-slate-500">You’re all caught up.</p>
                                    @endforelse
                                </div>

                                <a href="{{ route('notifications.index') }}" @click="notificationsOpen = false"
                                    class="block border-t border-slate-100 px-4 py-3 text-center text-sm font-semibold text-[#005BFF] transition hover:bg-slate-50">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    <div class="relative">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            @click.outside="userMenuOpen = false"
                            :aria-expanded="userMenuOpen"
                            aria-label="Open profile menu"
                            class="flex items-center gap-2 rounded-lg p-1.5 text-left hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500"
                        >
                            @if (auth()->user()->profileImage())
                                <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-8 w-8 rounded-full object-cover ring-2 ring-white">
                            @else
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">
                                    {{ strtoupper(substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}
                                </span>
                            @endif
                            <span class="hidden max-w-36 truncate text-sm font-medium text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                            <x-icon name="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block" />
                        </button>
                        <div
                            x-cloak
                            x-show="userMenuOpen"
                            x-transition.origin.top.right
                            class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg shadow-slate-900/5"
                        >
                            <div class="border-b border-slate-100 px-3 py-2">
                                <p class="truncate text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ \App\Support\AdminDashboardAccess::profileUrlFor(auth()->user()) }}" class="menu-link">
                                <x-icon name="user-round" class="h-4 w-4" /> My profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="menu-link w-full text-left">
                                    <x-icon name="log-out" class="h-4 w-4" /> Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" @class([
                'mx-auto w-full max-w-[1440px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8' => ! request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*', 'supplier.material_requests.*', 'purchase-orders.*', 'purchase-history.*', 'supplier.payment_profiles.*', 'role.shipments-delivery.*', 'notifications.*') && ! (request()->routeIs('role.dashboard') && auth()->user()->can('manage material listings') && ! auth()->user()->can('view reports')),
                'w-full max-w-none min-h-screen p-0' => request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*', 'supplier.material_requests.*', 'purchase-orders.*', 'purchase-history.*', 'supplier.payment_profiles.*', 'role.shipments-delivery.*', 'notifications.*') || (request()->routeIs('role.dashboard') && auth()->user()->can('manage material listings') && ! auth()->user()->can('view reports')),
                'bg-[#f1f2f4]' => request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*', 'supplier.material_requests.*', 'purchase-orders.*', 'purchase-history.*', 'supplier.payment_profiles.*', 'role.shipments-delivery.*', 'notifications.*') || (request()->routeIs('role.dashboard') && auth()->user()->can('manage material listings') && ! auth()->user()->can('view reports')),
            ])>
                @if (session('success') && ! request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*', 'supplier.payment_profiles.show', 'role.employee-wages.*', 'role.production-plans.index'))
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
                @isset($slot)
                    {{ $slot }}
                @endisset
            </main>
        </div>
    </div>
    <div id="sidebar-hover-tooltip" role="tooltip" aria-hidden="true"
        class="pointer-events-none fixed z-[100] hidden -translate-y-1/2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-medium text-white shadow-lg"></div>
    @yield('scripts')
    <script>
        (() => {
            const tooltip = document.getElementById('sidebar-hover-tooltip');
            const sidebar = document.querySelector('aside[aria-label="Main navigation"]');
            if (!tooltip || !sidebar) return;

            const hideTooltip = () => tooltip.classList.add('hidden');

            sidebar.addEventListener('mouseover', event => {
                const link = event.target.closest('.sidebar-link');
                if (!link || !sidebar.classList.contains('sidebar-collapsed') || window.innerWidth < 1024 || link.contains(event.relatedTarget)) return;

                const label = link.querySelector('span')?.textContent.trim().replace(/\s+/g, ' ');
                if (!label) return;

                const bounds = link.getBoundingClientRect();
                tooltip.textContent = label;
                tooltip.style.left = `${sidebar.getBoundingClientRect().right + 8}px`;
                tooltip.style.top = `${bounds.top + bounds.height / 2}px`;
                tooltip.classList.remove('hidden');
            });

            sidebar.addEventListener('mouseout', event => {
                const link = event.target.closest('.sidebar-link');
                if (link && !link.contains(event.relatedTarget)) hideTooltip();
            });

            sidebar.addEventListener('mouseleave', hideTooltip);
            window.addEventListener('resize', hideTooltip);
        })();
    </script>
</body>
</html>
