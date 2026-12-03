            @canany([
                'view production tasks',
                'view production progress',
                'record material usage',
                'view quality
                control',
                'submit daily reports',
                ])
                <p class="sidebar-label mt-8" :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production') }}</p>
                <nav class="space-y-1" aria-label="{{ __('Production') }}">
                    @can('view production tasks')
                        <a href="{{ $moduleLink('production-tasks') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'production-tasks',
                            ]) :title="sidebarCollapsed ? 'Production Tasks' : null">
                            <x-icon name="layout-dashboard" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production Tasks') }}</span>
                        </a>
                    @endcan
                    @can('view production progress')
                        <a href="{{ $moduleLink('production-progress') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'production-progress',
                            ]) :title="sidebarCollapsed ? 'Production Progress' : null">
                            <x-icon name="activity" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Production Progress') }}</span>
                        </a>
                    @endcan
                    @can('record material usage')
                        <a href="{{ $moduleLink('material-usage') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'material-usage',
                            ]) :title="sidebarCollapsed ? 'Material Usage' : null">
                            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Material Usage') }}</span>
                        </a>
                    @endcan
                    @can('view quality control')
                        <a href="{{ $moduleLink('quality-control') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'quality-control',
                            ]) :title="sidebarCollapsed ? 'Quality Control' : null">
                            <x-icon name="shield" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Quality Control') }}</span>
                        </a>
                    @endcan
                    @can('submit daily reports')
                        <a href="{{ $moduleLink('daily-reports') }}" @click="sidebarOpen = false"
                            @class([
                                'sidebar-link',
                                'sidebar-link-active' =>
                                    request()->routeIs('role.module') &&
                                    request()->route('module') === 'daily-reports',
                            ]) :title="sidebarCollapsed ? 'Daily Reports' : null">
                            <x-icon name="mail" class="h-[18px] w-[18px] shrink-0" />
                            <span :class="{ 'lg:hidden': sidebarCollapsed }">{{ __('Daily Reports') }}</span>
                        </a>
                    @endcan
                </nav>
            @endcanany
