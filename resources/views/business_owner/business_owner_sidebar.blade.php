{{-- =========================================================
     PROCUREMENT & SUPPLIERS
========================================================= --}}
@canany(['view supplier marketplace', 'view rfqs', 'view quotations', 'view purchase orders', 'view purchase history',
    'view shipments and delivery'])
    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Procurement & Suppliers') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Procurement and suppliers') }}">

        @can('view supplier marketplace')
            <a href="{{ $moduleLink('supplier-marketplace') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'supplier-marketplace',
            ])
                :title="sidebarCollapsed ? 'Supplier Marketplace' : null">
                <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Supplier Marketplace') }}</span>
            </a>
        @endcan

        @can('view rfqs')
            <a href="{{ $moduleLink('rfqs') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'rfqs',
            ])
                :title="sidebarCollapsed ? 'My RFQs' : null">
                <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('My RFQs') }}</span>
            </a>
        @endcan

        @can('view quotations')
            <a href="{{ $moduleLink('quotations') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'quotations',
            ])
                :title="sidebarCollapsed ? 'Quotations' : null">
                <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Quotations') }}</span>
            </a>
        @endcan

        @can('view purchase orders')
            <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'purchase-orders',
            ])
                :title="sidebarCollapsed ? 'Purchase Orders' : null">
                <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase Orders') }}</span>
            </a>
        @endcan

        @can('view purchase history')
            <a href="{{ $moduleLink('purchase-history') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'purchase-history',
            ])
                :title="sidebarCollapsed ? 'Purchase History' : null">
                <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase History') }}</span>
            </a>
        @endcan

        @can('view shipments and delivery')
            <a href="{{ $moduleLink('shipments') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'shipments',
            ])
                :title="sidebarCollapsed ? 'Shipments & Delivery Tracking' : null">
                <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Shipments & Delivery Tracking') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
     SALES & CUSTOMERS
========================================================= --}}
@canany(['view customers', 'view sales', 'view sales history', 'view sales payments'])
    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Sales & Customers') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Sales and customers') }}">

        @can('view customers')
            <a href="{{ $moduleLink('customers') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'customers',
            ])
                :title="sidebarCollapsed ? 'Customers' : null">
                <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Customers') }}</span>
            </a>
        @endcan

        @can('view sales')
            <a href="{{ $moduleLink('sales') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'sales',
            ])
                :title="sidebarCollapsed ? 'Sales Records' : null">
                <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales Records') }}</span>
            </a>
        @endcan

        @can('view sales history')
            <a href="{{ $moduleLink('sales-history') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'sales-history',
            ])
                :title="sidebarCollapsed ? 'Sales History' : null">
                <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales History') }}</span>
            </a>
        @endcan

        @can('view sales payments')
            <a href="{{ $moduleLink('sales-payments') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'sales-payments',
            ])
                :title="sidebarCollapsed ? 'Sales Payments' : null">
                <x-icon name="key-round" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales Payments') }}</span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
     FINANCE & PAYMENTS
========================================================= --}}
@canany([
    'view supplier payment requests',
    'view supplier payment records',
    'view employee wages',
    'view employee wage
    payments',
    ])
    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Finance & Payments') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Finance and payments') }}">

        @can('view supplier payment requests')
            <a href="{{ $moduleLink('supplier-payment-requests') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'supplier-payment-requests',
            ])
                :title="sidebarCollapsed ? 'Supplier Payment Requests' : null">
                <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Supplier Payment Requests') }}
                </span>
            </a>
        @endcan

        @can('view supplier payment records')
            <a href="{{ $moduleLink('supplier-payment-records') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'supplier-payment-records',
            ])
                :title="sidebarCollapsed ? 'Supplier Payment Records' : null">
                <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Supplier Payment Records') }}
                </span>
            </a>
        @endcan

        @can('view employee wages')
            <a href="{{ $moduleLink('employee-wages') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'employee-wages',
            ])
                :title="sidebarCollapsed ? 'Employee Wages' : null">
                <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employee Wages') }}</span>
            </a>
        @endcan

        @can('view employee wage payments')
            <a href="{{ $moduleLink('employee-wage-payments') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'employee-wage-payments',
            ])
                :title="sidebarCollapsed ? 'Employee Wage Payments' : null">
                <x-icon name="key-round" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Employee Wage Payments') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany


{{-- =========================================================
     BUSINESS MANAGEMENT
========================================================= --}}
@canany(['view employees', 'view access requests', 'view task assignments', 'view reports'])
    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Business Management') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Business management') }}">

        {{-- EMPLOYEE MANAGEMENT --}}
        @canany(['view employees', 'view access requests'])
            @can('view employees')
                <a href="{{ $moduleLink('employees') }}" @click="sidebarOpen = false" @class([
                    'sidebar-link',
                    'sidebar-link-active' =>
                        request()->routeIs('role.module') &&
                        request()->route('module') === 'employees',
                ])
                    :title="sidebarCollapsed ? 'Employees' : null">
                    <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employees') }}</span>
                </a>
            @endcan

            @can('view access requests')
                <a href="{{ $moduleLink('access-requests') }}" @click="sidebarOpen = false" @class([
                    'sidebar-link',
                    'sidebar-link-active' =>
                        request()->routeIs('role.module') &&
                        request()->route('module') === 'access-requests',
                ])
                    :title="sidebarCollapsed ? 'Employee Requests & Responses' : null">
                    <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                    <span :class="{ 'lg:hidden': sidebarCollapsed }">
                        {{ __('Employee Requests & Responses') }}
                    </span>
                </a>
            @endcan
        @endcanany

        {{-- TASK ASSIGNMENT --}}
        @can('view task assignments')
            <a href="{{ $moduleLink('task-assignments') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'task-assignments',
            ])
                :title="sidebarCollapsed ? 'Task Assignment' : null">
                <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Task Assignment') }}</span>
            </a>
        @endcan

        {{-- REPORTS & ANALYTICS --}}
        @can('view reports')
            <a href="{{ $moduleLink('reports') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'reports',
            ])
                :title="sidebarCollapsed ? 'Reports & Analytics' : null">
                <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Reports & Analytics') }}</span>
            </a>
        @endcan

    </nav>
@endcanany
