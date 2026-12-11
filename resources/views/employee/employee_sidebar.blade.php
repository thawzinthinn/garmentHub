{{-- PRODUCTION MANAGEMENT --}}
@canany(['view production tasks', 'submit daily reports'])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Production Management') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Production Management') }}">

        {{-- Production Planning & Tasks --}}
        @can('view production tasks')
            <a href="{{ $moduleLink('production-tasks') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'production-tasks',
            ])
                :title="sidebarCollapsed ? 'Production Planning & Tasks' : null">

                <x-icon name="calendar-days" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Planning & Tasks') }}
                </span>
            </a>
        @endcan
        {{-- Production Reports --}}
        @can('submit daily reports')
            <a href="{{ $moduleLink('daily-reports') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'daily-reports',
            ])
                :title="sidebarCollapsed ? 'Production Reports' : null">

                <x-icon name="chart-column" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Reports') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany

{{-- INVENTORY MANAGEMENT --}}

@canany([
    'view raw materials',
    'view finished goods',
    'view stock movements',
    'view purchase orders',
    'view goods
    receiving',
    'view low stock alerts',
    'view inventory reports',
    ])

    <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">
        {{ __('Inventory Management') }}
    </p>

    <nav class="space-y-1" aria-label="{{ __('Inventory Management') }}">

        {{-- Raw Materials --}}
        @can('view raw materials')
            <a href="{{ $moduleLink('raw-materials') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'raw-materials',
            ])
                :title="sidebarCollapsed ? 'Raw Materials' : null">

                <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Raw Materials') }}
                </span>
            </a>
        @endcan


        {{-- Finished Goods --}}
        @can('view finished goods')
            <a href="{{ $moduleLink('finished-goods') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'finished-goods',
            ])
                :title="sidebarCollapsed ? 'Finished Goods' : null">

                <x-icon name="package" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Finished Goods') }}
                </span>
            </a>
        @endcan


        {{-- Stock Movements --}}
        @can('view stock movements')
            <a href="{{ $moduleLink('stock-movements') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'stock-movements',
            ])
                :title="sidebarCollapsed ? 'Stock Movements' : null">

                <x-icon name="arrow-left-right" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Stock Movements') }}
                </span>
            </a>
        @endcan

        {{-- Purchase Orders (View Only) --}}
        @can('view purchase orders')
            <a href="{{ $moduleLink('inventory-purchase-orders') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'inventory-purchase-orders',
            ])
                :title="sidebarCollapsed ? 'Purchase Orders' : null">

                <x-icon name="shopping-cart" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Purchase Orders') }}
                </span>
            </a>
        @endcan

        {{-- Goods Receiving --}}
        @can('view goods receiving')
            <a href="{{ $moduleLink('goods-receiving') }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' =>
                    request()->routeIs('role.module') &&
                    request()->route('module') === 'goods-receiving',
            ])
                :title="sidebarCollapsed ? 'Goods Receiving' : null">

                <x-icon name="package-check" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Goods Receiving') }}
                </span>
            </a>
        @endcan


        {{-- Low Stock Alerts --}}
        @can('view low stock alerts')
            <a href="{{ $moduleLink('production-manager-low-stock-alerts') }}" @click="sidebarOpen = false"
                @class([
                    'sidebar-link',
                    'sidebar-link-active' =>
                        request()->routeIs('role.module') &&
                        request()->route('module') === 'production-manager-low-stock-alerts',
                ]) :title="sidebarCollapsed ? 'Low Stock Alerts' : null">

                <x-icon name="triangle-alert" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Low Stock Alerts') }}
                </span>
            </a>
        @endcan


        {{-- Inventory Reports --}}
        @can('view inventory reports')
            <a href="{{ $moduleLink('production-manager-inventory-reports') }}" @click="sidebarOpen = false"
                @class([
                    'sidebar-link',
                    'sidebar-link-active' =>
                        request()->routeIs('role.module') &&
                        request()->route('module') === 'production-manager-inventory-reports',
                ]) :title="sidebarCollapsed ? 'Inventory Reports' : null">

                <x-icon name="chart-column" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Inventory Reports') }}
                </span>
            </a>
        @endcan

    </nav>
@endcanany
