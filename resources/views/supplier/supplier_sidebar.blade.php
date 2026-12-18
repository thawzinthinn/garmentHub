        @if ($activeRoleSlug)
            @canany([
                'manage material listings',
                'view material requests',
                'view purchase orders',
                'view shipments and
                delivery',
                ])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Supplier Workspace</p>
                <nav class="space-y-1" aria-label="Supplier workspace">
                    @can('manage material listings')
                        <a href="{{ $moduleLink('supplier-material-listings') }}" @click="sidebarOpen = false"
                            style="{{ request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*') || (request()->routeIs('role.module') && request()->route('module') === 'supplier-material-listings') ? 'background-color: #005BFF !important;' : '' }}"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.supplier.material-listings.*', 'supplier.material-listings.*') ||
                                    (request()->routeIs('role.module') &&
                                    request()->route('module') === 'supplier-material-listings'),
                            ])>
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Material Listings</span>
                        </a>
                    @endcan
                    @can('view material requests')
                        <a href="{{ $moduleLink('supplier-material-requests') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('supplier.material_requests.index') ||
                                    (request()->routeIs('role.module') &&
                                    request()->route('module') === 'supplier-material-requests'),
                            ])>
                            <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Material Requests</span>
                        </a>
                    @endcan
                    @can('view purchase orders')
                        <a href="{{ $moduleLink('purchase-orders') }}" @click="sidebarOpen = false" @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('purchase-orders.index') ||
                                (request()->routeIs('role.module') && request()->route('module') === 'purchase-orders'),
                        ])>
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Payment History</span>
                        </a>
                    @endcan
                    @can('view material requests')
                        <a href="{{ route('supplier.payment_profiles.index', ['roleSlug' => $activeRoleSlug]) }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' => request()->routeIs('supplier.payment_profiles.*'),
                            ])>
                            <x-icon name="wallet" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Payment Profile</span>
                        </a>
                    @endcan
                    @can('view shipments and delivery')
                        <a href="{{ route('role.shipments-delivery.index', ['roleSlug' => $activeRoleSlug]) }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' => request()->routeIs('role.shipments-delivery.*'),
                            ])>
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Shipments &amp; Delivery</span>
                        </a>
                        <a href="{{ route('role.damage-reports.index', ['roleSlug' => $activeRoleSlug]) }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' => request()->routeIs('role.damage-reports.*'),
                            ])>
                            <x-icon name="alert-triangle" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">Damage Reports</span>
                        </a>
                    @endcan
                </nav>
            @endcanany
        @endif
