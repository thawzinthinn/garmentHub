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
                :title="sidebarCollapsed ? 'Production Plans' : null">

                <x-icon name="calendar-days" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Production Plans') }}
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
                'sidebar-link-active' => request()->routeIs('role.raw-materials.*'),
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
                    (request()->routeIs('role.module') && request()->route('module') === 'finished-goods') ||
                    request()->routeIs('role.finished-goods.*'),
            ])
                :title="sidebarCollapsed ? 'Finished Goods' : null">

                <x-icon name="package" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Finished Goods') }}
                </span>
            </a>
        @endcan


        {{-- Goods Receiving --}}
        @can('view goods receiving')
            <a href="{{ route('role.goods-receiving.index', ['roleSlug' => request()->route('roleSlug')]) }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' => request()->routeIs('role.goods-receiving.*'),
            ])
                :title="sidebarCollapsed ? 'Goods Receiving' : null">

                <x-icon name="package-check" class="h-[18px] w-[18px] shrink-0" />

                <span :class="{ 'lg:hidden': sidebarCollapsed }">
                    {{ __('Goods Receiving') }}
                </span>
            </a>
        @endcan

        @can('view goods receiving')
            <a href="{{ route('role.replacement-deliveries.index', ['roleSlug' => request()->route('roleSlug')]) }}" @click="sidebarOpen = false" @class([
                'sidebar-link',
                'sidebar-link-active' => request()->routeIs('role.replacement-deliveries.*'),
            ]) :title="sidebarCollapsed ? 'Replacement Deliveries' : null">
                <x-icon name="truck" class="h-[18px] w-[18px] shrink-0" />
                <span :class="{ 'lg:hidden': sidebarCollapsed }">Replacement Deliveries</span>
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
