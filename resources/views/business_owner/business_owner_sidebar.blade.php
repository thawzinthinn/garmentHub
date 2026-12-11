{{-- =========================================================
    PROCUREMENT & SUPPLIERS
========================================================= --}}
@canany(['view supplier marketplace', 'view rfqs', 'view purchase orders', 'view purchase history'])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Procurement & Suppliers') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Procurement and suppliers') }}">

        @can('view supplier marketplace')
            <a href="{{ $moduleLink('supplier-marketplace') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('supplier.marketplace.index') || (request()->routeIs('role.module') && request()->route('module') === 'supplier-marketplace') ? 'active' : '' }}">
                <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Supplier Marketplace') }}
                </span>
            </a>
        @endcan

        @can('view rfqs')
            <a href="{{ $moduleLink('rfqs') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('rfqs.index') || (request()->routeIs('role.module') && request()->route('module') === 'rfqs') ? 'active' : '' }}">
                <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('My RFQs') }}
                </span>
            </a>
        @endcan

        @can('view purchase orders')
            <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'purchase-orders' ? 'active' : '' }}">
                <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Purchase Orders') }}
                </span>
            </a>
        @endcan

        @can('view purchase history')
            <a href="{{ $moduleLink('purchase-history') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'purchase-history' ? 'active' : '' }}">
                <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Purchase History') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
    SALES & CUSTOMERS
========================================================= --}}
@canany(['view customers', 'view sales'])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Sales & Customers') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Sales and customers') }}">

        @can('view customers')
            <a href="{{ $moduleLink('customers') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'customers' ? 'active' : '' }}">
                <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Customers') }}
                </span>
            </a>
        @endcan

        @can('view sales')
            <a href="{{ $moduleLink('sales') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'sales' ? 'active' : '' }}">
                <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Sales Records') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
    EMPLOYEE MANAGEMENT
========================================================= --}}
@canany(['view employees', 'view employee wages', 'view access requests'])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Employee Management') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Employee management') }}">

        @can('view employees')
            <a href="{{ $moduleLink('employees') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'employees' ? 'active' : '' }}">
                <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Employees') }}
                </span>
            </a>
        @endcan

        @can('view employee wages')
            <a href="{{ $moduleLink('employee-wages') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'employee-wages' ? 'active' : '' }}">
                <x-icon name="wallet" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Employee Wages') }}
                </span>
            </a>
        @endcan

        @can('view access requests')
            <a href="{{ $moduleLink('access-requests') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'access-requests' ? 'active' : '' }}">
                <x-icon name="user-check" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Join Requests') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
    BUSINESS OVERVIEW
========================================================= --}}
@canany(['view manufacturing', 'view inventory', 'view reports'])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Business Overview') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Business overview') }}">

        {{-- Production Overview --}}
        @can('view manufacturing')
            <a href="{{ $moduleLink('production-overview') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'production-overview' ? 'active' : '' }}">
                <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Overview') }}
                </span>
            </a>
        @endcan

        {{-- Inventory Overview --}}
        @can('view inventory')
            <a href="{{ $moduleLink('inventory-overview') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'inventory-overview' ? 'active' : '' }}">
                <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Inventory Overview') }}
                </span>
            </a>

            {{-- Low Stock Alerts --}}
            <a href="{{ $moduleLink('low-stock-alerts') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'low-stock-alerts' ? 'active' : '' }}">
                <x-icon name="alert-triangle" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Low Stock Alerts') }}
                </span>
            </a>
        @endcan

        {{-- Production and Inventory Reports --}}
        @can('view reports')
            <a href="{{ $moduleLink('production-reports') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'production-reports' ? 'active' : '' }}">
                <x-icon name="chart-column" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Reports') }}
                </span>
            </a>

            <a href="{{ $moduleLink('inventory-reports') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.module') && request()->route('module') === 'inventory-reports' ? 'active' : '' }}">
                <x-icon name="chart-bar" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Inventory Reports') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


