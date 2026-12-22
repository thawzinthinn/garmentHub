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
                class="sidebar-link {{ request()->routeIs('rfqs.index', 'rfqs.payment') || (request()->routeIs('role.module') && request()->route('module') === 'rfqs') ? 'active' : '' }}">
                <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('My RFQs') }}
                </span>
            </a>
        @endcan

        @can('view purchase orders')
            <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('purchase-orders.index') ? 'active' : '' }}">
                <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Payment History') }}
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
                class="sidebar-link {{ request()->routeIs('role.sales.*') || (request()->routeIs('role.module') && request()->route('module') === 'sales') ? 'active' : '' }}">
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
                class="sidebar-link {{ request()->routeIs('role.employee-wages.*') || (request()->routeIs('role.module') && request()->route('module') === 'employee-wages') ? 'active' : '' }}">
                <x-icon name="wallet" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Employee Wages') }}
                </span>
            </a>
        @endcan

        @can('view employees')
            <a href="{{ $moduleLink('access-requests') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.access-requests.index') ? 'active' : '' }}">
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

        @can('view manufacturing')
            <a href="{{ $moduleLink('production-plans') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.production-plans.*') ? 'active' : '' }}">
                <x-icon name="clipboard-list" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Plans') }}
                </span>
            </a>

            <a href="{{ $moduleLink('finished-goods') }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.finished-goods.*') || (request()->routeIs('role.module') && request()->route('module') === 'finished-goods') ? 'active' : '' }}">
                <x-icon name="package-check" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Finished Goods') }}</span>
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

            <a href="{{ $moduleLink('raw-materials') }}" @click="sidebarOpen = false"
                @class([
                    'sidebar-link',
                    'sidebar-link-active' => request()->routeIs('role.raw-materials.*'),
                ])
                @if (request()->routeIs('role.raw-materials.*')) aria-current="page" @endif>
                <x-icon name="database" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Raw Materials') }}
                </span>
            </a>

            {{-- Material Requests --}}
            <a href="{{ route('role.low-stock-alerts.index', ['roleSlug' => request()->route('roleSlug')]) }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.low-stock-alerts.*') ? 'active' : '' }}">
                <x-icon name="alert-triangle" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Material Requests') }}
                </span>
            </a>
        @endcan

        @can('view goods receiving')
            <a href="{{ route('role.goods-receipt-report.index', ['roleSlug' => request()->route('roleSlug')]) }}" @click="sidebarOpen = false"
                class="sidebar-link {{ request()->routeIs('role.goods-receipt-report.*') ? 'active' : '' }}">
                <x-icon name="clipboard-check" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Goods Receiving History') }}</span>
            </a>
        @endcan

    </nav>
@endcanany


