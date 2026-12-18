        @if ($activeRoleSlug)
            @can('manage system permissions')
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">Platform</p>
                <nav class="space-y-1" aria-label="Platform management">
                    <a href="{{ $moduleLink('platform-business-management') }}" @click="sidebarOpen = false"
                        @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.platform-business-management.index') ||
                                (request()->routeIs('role.module') &&
                                request()->route('module') === 'platform-business-management'),
                        ])>
                        <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Business Account</span>
                    </a>
                    <a href="{{ $moduleLink('platform-supplier-management') }}" @click="sidebarOpen = false"
                        @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.platform-supplier-management.index') ||
                                (request()->routeIs('role.module') &&
                                request()->route('module') === 'platform-supplier-management'),
                        ])>
                        <x-icon name="folder" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Supplier Account</span>
                    </a>
                    <a href="{{ $moduleLink('marketplace-monitoring') }}" @click="sidebarOpen = false"
                        @class([
                            'sidebar-link',
                            'sidebar-link-active' =>
                                request()->routeIs('role.marketplace-monitoring.index') ||
                                (request()->routeIs('role.module') &&
                                request()->route('module') === 'marketplace-monitoring'),
                        ])>
                        <x-icon name="check-circle" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Marketplace Monitoring</span>
                    </a>
                </nav>
            @endcan
        @endif
