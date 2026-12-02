@php
    $activeRoleSlug = ($activeRole ?? null) && isset($roleSlugs[$activeRole->id])
        ? $roleSlugs[$activeRole->id]
        : null;
    $moduleLink = fn (string $module) => $activeRoleSlug
        ? route('role.module', ['roleSlug' => $activeRoleSlug, 'module' => $module])
        : '#';
@endphp

<div
    x-cloak
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"
    aria-hidden="true"
></div>

<aside
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-800 bg-slate-950 text-slate-300 transition-[width,transform] duration-200 lg:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'lg:w-[5.5rem]': sidebarCollapsed }"
    aria-label="Main navigation"
>
    <div class="flex h-[4.5rem] items-center gap-3 border-b border-slate-800 px-5">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500 text-white">
            <x-icon name="check-circle" class="h-[18px] w-[18px]" />
        </span>
        <span class="truncate text-sm font-semibold tracking-wide text-white" :class="{ 'lg:hidden': sidebarCollapsed }">
            {{ auth()->user()->can('manage material listings') ? 'SupplyChain' : config('app.name', 'Workspace') }}
        </span>
    </div>

    <div class="flex-1 overflow-y-auto px-3 py-5">
        @if (isset($availableRoles) && $availableRoles->count() > 1)
            <label for="active-role-switcher" class="sidebar-label">Active role</label>
            <form method="POST" action="{{ route('active-role.update') }}" class="mb-5">
                @csrf
                <select id="active-role-switcher" name="role_id" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-200 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400/40"
                    aria-label="Switch active role" onchange="this.form.submit()">
                    @foreach ($availableRoles as $role)
                        <option value="{{ $role->id }}" @selected(($activeRole ?? null)?->id === $role->id)>
                            {{ \Illuminate\Support\Str::headline($role->name) }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
        <p class="sidebar-label" :class="{ 'lg:hidden': sidebarCollapsed }">Workspace</p>
        <nav class="space-y-1" aria-label="Workspace">
            @if (auth()->user()->can('manage system permissions') || auth()->user()->can('manage material listings'))
                <a href="{{ route('home') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('home')]) :title="sidebarCollapsed ? 'Home' : null">
                    <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">Home</span>
                </a>
            @endif
            @if (($activeRole ?? null) || auth()->user()->can('access-admin-dashboard'))
                <a href="{{ ($activeRole ?? null) ? route('role.dashboard', ['roleSlug' => $roleSlugs[$activeRole->id]]) : route('dashboard') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('dashboard', 'role.dashboard')]) :title="sidebarCollapsed ? 'Dashboard' : null">
                    <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">Dashboard</span>
                </a>
            @endif
            {{-- Role-scoped links need an active role. Hide them while previewing
                 the dashboard without authentication so route() never receives a
                 missing roleSlug. --}}
            @if (($activeRole ?? null) && isset($roleSlugs[$activeRole->id]))
                @if (! auth()->user()->can('manage system permissions'))
                @can('viewAny', \App\Models\User::class)
                    <a href="{{ route('role.users.index', ['roleSlug' => $roleSlugs[$activeRole->id]]) }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.users.*')]) :title="sidebarCollapsed ? 'Users' : null">
                        <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Users</span>
                    </a>
                @endcan
                @can('viewAny', \App\Models\Role::class)
                    <a href="{{ route('role.roles.index', ['roleSlug' => $roleSlugs[$activeRole->id]]) }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.roles.*')]) :title="sidebarCollapsed ? 'Roles' : null">
                        <x-icon name="shield" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Roles</span>
                    </a>
                @endcan
                @can('viewAny', \App\Models\Permission::class)
                    <a href="{{ route('role.permissions.index', ['roleSlug' => $roleSlugs[$activeRole->id]]) }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.permissions.*')]) :title="sidebarCollapsed ? 'Permissions' : null">
                        <x-icon name="key-round" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Permissions</span>
                    </a>
                @endcan
                @endif
            @endif
        </nav>

        @if ($activeRoleSlug && auth()->user()->can('manage material listings'))
            <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Supplier Workspace</p>
            <nav class="space-y-1" aria-label="Supplier workspace">
                @can('manage material listings')
                    <a href="{{ $moduleLink('supplier-material-listings') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'supplier-material-listings']) :title="sidebarCollapsed ? 'Material Listings' : null">
                        <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Material Listings</span>
                    </a>
                @endcan
                @can('view material requests')
                    <a href="{{ $moduleLink('supplier-material-requests') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'supplier-material-requests']) :title="sidebarCollapsed ? 'Material Requests' : null">
                        <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Material Requests</span>
                    </a>
                @endcan
                @can('view purchase orders')
                    <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'purchase-orders']) :title="sidebarCollapsed ? 'Purchase Orders' : null">
                        <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Purchase Orders</span>
                    </a>
                @endcan
                @can('view shipments and delivery')
                    <a href="{{ $moduleLink('shipments-delivery') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'shipments-delivery']) :title="sidebarCollapsed ? 'Shipments & Delivery' : null">
                        <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Shipments &amp; Delivery</span>
                    </a>
                @endcan
            </nav>
        @endif

        @if ($activeRoleSlug)
            @can('manage system permissions')
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Platform</p>
                <nav class="space-y-1" aria-label="Platform management">
                    <a href="{{ $moduleLink('platform-business-management') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'platform-business-management']) :title="sidebarCollapsed ? 'Business Management' : null">
                        <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Business Management</span>
                    </a>
                    <a href="{{ $moduleLink('platform-supplier-management') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'platform-supplier-management']) :title="sidebarCollapsed ? 'Supplier Management' : null">
                        <x-icon name="folder" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Supplier Management</span>
                    </a>
                    <a href="{{ $moduleLink('marketplace-monitoring') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'marketplace-monitoring']) :title="sidebarCollapsed ? 'Marketplace Monitoring' : null">
                        <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Marketplace Monitoring</span>
                    </a>
                    <a href="{{ $moduleLink('reports-activity-logs') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'reports-activity-logs']) :title="sidebarCollapsed ? 'Reports & Activity Logs' : null">
                        <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Reports &amp; Activity Logs</span>
                    </a>
                </nav>
            @endcan
        @endif

        @if ($activeRoleSlug && ! auth()->user()->can('manage system permissions') && ! auth()->user()->can('manage material listings'))
            @canany(['view supplier marketplace', 'view rfqs', 'view quotations', 'view purchase orders', 'view purchase history', 'view goods receiving'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Procurement & Suppliers') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Procurement and suppliers') }}">
                    @can('view supplier marketplace')
                        <a href="{{ $moduleLink('supplier-marketplace') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'supplier-marketplace']) :title="sidebarCollapsed ? 'Supplier Marketplace' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Supplier Marketplace') }}</span>
                        </a>
                    @endcan
                    @can('view rfqs')
                        <a href="{{ $moduleLink('rfqs') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'rfqs']) :title="sidebarCollapsed ? 'My RFQs' : null">
                            <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('My RFQs') }}</span>
                        </a>
                    @endcan
                    @can('view quotations')
                        <a href="{{ $moduleLink('quotations') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'quotations']) :title="sidebarCollapsed ? 'Quotations' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Quotations') }}</span>
                        </a>
                    @endcan
                    @can('view purchase orders')
                        <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'purchase-orders']) :title="sidebarCollapsed ? 'Purchase Orders' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase Orders') }}</span>
                        </a>
                    @endcan
                    @can('view purchase history')
                        <a href="{{ $moduleLink('purchase-history') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'purchase-history']) :title="sidebarCollapsed ? 'Purchase History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase History') }}</span>
                        </a>
                    @endcan
                    @can('view goods receiving')
                        <a href="{{ $moduleLink('goods-receiving') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'goods-receiving']) :title="sidebarCollapsed ? 'Goods Receiving' : null">
                            <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Goods Receiving') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view inventory', 'view raw materials', 'view products', 'view manufacturing'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Inventory & Manufacturing') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Inventory and manufacturing') }}">
                    @can('view inventory')
                        <a href="{{ $moduleLink('inventory') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'inventory']) :title="sidebarCollapsed ? 'Inventory Management' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Inventory Management') }}</span>
                        </a>
                    @endcan
                    @can('view raw materials')
                        <a href="{{ $moduleLink('raw-materials') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'raw-materials']) :title="sidebarCollapsed ? 'Raw Materials' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Raw Materials') }}</span>
                        </a>
                    @endcan
                    @can('view products')
                        <a href="{{ $moduleLink('products') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'products']) :title="sidebarCollapsed ? 'Product Management' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Product Management') }}</span>
                        </a>
                    @endcan
                    @can('view manufacturing')
                        <a href="{{ $moduleLink('manufacturing') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'manufacturing']) :title="sidebarCollapsed ? 'Manufacturing' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Manufacturing') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view customers', 'view sales', 'view sales history'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales & Customers') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Sales and customers') }}">
                    @can('view customers')
                        <a href="{{ $moduleLink('customers') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'customers']) :title="sidebarCollapsed ? 'Customers' : null">
                            <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Customers') }}</span>
                        </a>
                    @endcan
                    @can('view sales')
                        <a href="{{ $moduleLink('sales') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'sales']) :title="sidebarCollapsed ? 'Sales Records' : null">
                            <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales Records') }}</span>
                        </a>
                    @endcan
                    @can('view sales history')
                        <a href="{{ $moduleLink('sales-history') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'sales-history']) :title="sidebarCollapsed ? 'Sales History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales History') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view payments', 'view payment history', 'view expenses', 'view employee wages'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Finance & Payments') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Finance and payments') }}">
                    @can('view payments')
                        <a href="{{ $moduleLink('payments') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'payments']) :title="sidebarCollapsed ? 'Payments' : null">
                            <x-icon name="key-round" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Payments') }}</span>
                        </a>
                    @endcan
                    @can('view payment history')
                        <a href="{{ $moduleLink('payment-history') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'payment-history']) :title="sidebarCollapsed ? 'Payment History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Payment History') }}</span>
                        </a>
                    @endcan
                    @can('view expenses')
                        <a href="{{ $moduleLink('expenses') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'expenses']) :title="sidebarCollapsed ? 'Expenses' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Expenses') }}</span>
                        </a>
                    @endcan
                    @can('view employee wages')
                        <a href="{{ $moduleLink('employee-wages') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'employee-wages']) :title="sidebarCollapsed ? 'Employee Wages' : null">
                            <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employee Wages') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view employees', 'view reports', 'view business profile'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Business Management') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Business management') }}">
                    @can('view employees')
                        <a href="{{ $moduleLink('employees') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'employees']) :title="sidebarCollapsed ? 'Employee Management' : null">
                            <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employee Management') }}</span>
                        </a>
                    @endcan
                    @can('view reports')
                        <a href="{{ $moduleLink('reports') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'reports']) :title="sidebarCollapsed ? 'Reports & Analytics' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Reports & Analytics') }}</span>
                        </a>
                    @endcan
                    @can('view business profile')
                        <a href="{{ $moduleLink('business-profile') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'business-profile']) :title="sidebarCollapsed ? 'Business Profile' : null">
                            <x-icon name="user-round" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Business Profile') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view production tasks', 'view production progress', 'record material usage', 'view quality control', 'submit daily reports'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Production') }}">
                    @can('view production tasks')
                        <a href="{{ $moduleLink('production-tasks') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'production-tasks']) :title="sidebarCollapsed ? 'Production Tasks' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production Tasks') }}</span>
                        </a>
                    @endcan
                    @can('view production progress')
                        <a href="{{ $moduleLink('production-progress') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'production-progress']) :title="sidebarCollapsed ? 'Production Progress' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production Progress') }}</span>
                        </a>
                    @endcan
                    @can('record material usage')
                        <a href="{{ $moduleLink('material-usage') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'material-usage']) :title="sidebarCollapsed ? 'Material Usage' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Material Usage') }}</span>
                        </a>
                    @endcan
                    @can('view quality control')
                        <a href="{{ $moduleLink('quality-control') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'quality-control']) :title="sidebarCollapsed ? 'Quality Control' : null">
                            <x-icon name="shield" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Quality Control') }}</span>
                        </a>
                    @endcan
                    @can('submit daily reports')
                        <a href="{{ $moduleLink('daily-reports') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('role.module') && request()->route('module') === 'daily-reports']) :title="sidebarCollapsed ? 'Daily Reports' : null">
                            <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Daily Reports') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany
        @endif

        @if (! auth()->user()->can('manage system permissions') && ! auth()->user()->can('manage material listings') && auth()->user()->can('manage master data'))
            <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Master Data</p>
            <nav class="space-y-1" aria-label="Master Data">
                <a href="{{ route('master-data-categories.index') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('master-data-categories.*')]) :title="sidebarCollapsed ? 'Master Data Categories' : null">
                    <x-icon name="folder-tree" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">Categories</span>
                </a>
                <a href="{{ route('master-data-items.index') }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('master-data-items.*')]) :title="sidebarCollapsed ? 'Master Data Items' : null">
                    <x-icon name="list" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">Items</span>
                </a>
            </nav>
        @endif

        <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Account</p>
        <nav class="space-y-1" aria-label="Account">
            <a href="{{ \App\Support\AdminDashboardAccess::profileUrlFor(auth()->user()) }}" @click="sidebarOpen = false" @class(['sidebar-link', 'sidebar-link-active' => request()->routeIs('profile.*', 'role.profile*')]) :title="sidebarCollapsed ? 'My profile' : null">
                <x-icon name="user-round" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ auth()->user()->can('manage system permissions') ? 'Admin Profile' : 'My profile' }}</span>
            </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left" :title="sidebarCollapsed ? 'Logout' : null">
                <x-icon name="log-out" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">Logout</span>
            </button>
        </form>
    </div>

    <div class="border-t border-slate-800 p-3">
        <div class="flex items-center gap-3 rounded-lg px-2 py-2">
            @if (auth()->user()->profileImage())
                <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover ring-2 ring-slate-800">
            @else
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-800 text-xs font-semibold text-slate-200">
                    {{ strtoupper(substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}
                </span>
            @endif
            <div class="min-w-0 flex-1" :class="{ 'lg:hidden': sidebarCollapsed }">
                <p class="truncate text-sm font-medium text-slate-100">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</aside>
