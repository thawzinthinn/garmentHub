            @canany([
                'view supplier marketplace',
                'view rfqs',
                'view quotations',
                'view purchase orders',
                'view purchase
                history',
                'view goods receiving',
                ])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Procurement & Suppliers') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Procurement and suppliers') }}">
                    @can('view supplier marketplace')
                        <a href="{{ $moduleLink('supplier-marketplace') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'supplier-marketplace',
                            ]) :title="sidebarCollapsed ? 'Supplier Marketplace' : null">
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
                        <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'purchase-orders',
                            ]) :title="sidebarCollapsed ? 'Purchase Orders' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase Orders') }}</span>
                        </a>
                    @endcan
                    @can('view purchase history')
                        <a href="{{ $moduleLink('purchase-history') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'purchase-history',
                            ]) :title="sidebarCollapsed ? 'Purchase History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Purchase History') }}</span>
                        </a>
                    @endcan
                    @can('view goods receiving')
                        <a href="{{ $moduleLink('goods-receiving') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'goods-receiving',
                            ]) :title="sidebarCollapsed ? 'Goods Receiving' : null">
                            <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Goods Receiving') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view inventory', 'view raw materials', 'view products', 'view manufacturing'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Inventory & Manufacturing') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Inventory and manufacturing') }}">
                    @can('view inventory')
                        <a href="{{ $moduleLink('inventory') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.module') &&
                                request()->route('module') === 'inventory',
                        ])
                            :title="sidebarCollapsed ? 'Inventory Management' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Inventory Management') }}</span>
                        </a>
                    @endcan
                    @can('view raw materials')
                        <a href="{{ $moduleLink('raw-materials') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'raw-materials',
                            ]) :title="sidebarCollapsed ? 'Raw Materials' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Raw Materials') }}</span>
                        </a>
                    @endcan
                    @can('view products')
                        <a href="{{ $moduleLink('products') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.module') &&
                                request()->route('module') === 'products',
                        ])
                            :title="sidebarCollapsed ? 'Product Management' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Product Management') }}</span>
                        </a>
                    @endcan
                    @can('view manufacturing')
                        <a href="{{ $moduleLink('manufacturing') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'manufacturing',
                            ]) :title="sidebarCollapsed ? 'Manufacturing' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Manufacturing') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view customers', 'view sales', 'view sales history'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales & Customers') }}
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
                        <a href="{{ $moduleLink('sales-history') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'sales-history',
                            ]) :title="sidebarCollapsed ? 'Sales History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Sales History') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view payments', 'view payment history', 'view expenses', 'view employee wages'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Finance & Payments') }}
                </p>
                <nav class="space-y-1" aria-label="{{ __('Finance and payments') }}">
                    @can('view payments')
                        <a href="{{ $moduleLink('payments') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.module') &&
                                request()->route('module') === 'payments',
                        ])
                            :title="sidebarCollapsed ? 'Payments' : null">
                            <x-icon name="key-round" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Payments') }}</span>
                        </a>
                    @endcan
                    @can('view payment history')
                        <a href="{{ $moduleLink('payment-history') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'payment-history',
                            ]) :title="sidebarCollapsed ? 'Payment History' : null">
                            <x-icon name="clock-3" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Payment History') }}</span>
                        </a>
                    @endcan
                    @can('view expenses')
                        <a href="{{ $moduleLink('expenses') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.module') &&
                                request()->route('module') === 'expenses',
                        ])
                            :title="sidebarCollapsed ? 'Expenses' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Expenses') }}</span>
                        </a>
                    @endcan
                    @can('view employee wages')
                        <a href="{{ $moduleLink('employee-wages') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'employee-wages',
                            ]) :title="sidebarCollapsed ? 'Employee Wages' : null">
                            <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employee Wages') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

            @canany(['view employees', 'view reports', 'view business profile'])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Business Management') }}
                </p>
                <nav class="space-y-1" aria-label="{{ __('Business management') }}">
                    @can('view employees')
                        <a href="{{ $moduleLink('employees') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.module') &&
                                request()->route('module') === 'employees',
                        ])
                            :title="sidebarCollapsed ? 'Employee Management' : null">
                            <x-icon name="users" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Employee Management') }}</span>
                        </a>
                    @endcan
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
                    @can('view business profile')
                        <a href="{{ $moduleLink('business-profile') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'business-profile',
                            ]) :title="sidebarCollapsed ? 'Business Profile' : null">
                            <x-icon name="user-round" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Business Profile') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany

