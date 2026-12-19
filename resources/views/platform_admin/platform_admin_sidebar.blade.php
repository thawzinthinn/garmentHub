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
                        <x-icon name="building-2" class="h-[18px] w-[18px] shrink-0" />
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
                        <x-icon name="store" class="h-[18px] w-[18px] shrink-0" />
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
                        <x-icon name="chart-column" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Marketplace Monitoring</span>
                    </a>
                    <a href="{{ route('admin.contact-messages.index') }}" @click="sidebarOpen = false"
                        @class([
                            'sidebar-link',
                            'sidebar-link-active' => request()->routeIs('admin.contact-messages.*'),
                        ])>
                        <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                        <span :class="{ 'lg:hidden': sidebarCollapsed }">Contact Messages</span>
                    </a>
                </nav>
            @endcan
        @endif
