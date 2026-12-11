@extends('layouts.app')

@section('title', 'Low Stock Alerts')

@section('content')
    <div x-data="employeeLowStockAlertsPage()" class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <span>Employer</span>
                    <span>/</span>
                    <span>Inventory Management</span>
                    <span>/</span>
                    <span class="text-gray-700 dark:text-gray-200">Low Stock Alerts</span>
                </div>

                <div class="mt-3 flex items-center gap-3">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                        <x-icon name="alert-triangle" class="h-6 w-6" />
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Low Stock Alerts
                        </h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Monitor material shortages and report inventory issues to the Business Owner.
                        </p>
                    </div>
                </div>
            </div>

            <button type="button" @click="exportAlerts()"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                <x-icon name="download" class="h-4 w-4" />
                Export Alerts
            </button>
        </div>

        {{-- Notification --}}
        <div x-cloak x-show="notification.show" x-transition class="flex items-start gap-3 rounded-xl border p-4"
            :class="notification.type === 'success' ?
                'border-green-200 bg-green-50 text-green-800 dark:border-green-900 dark:bg-green-900/20 dark:text-green-300' :
                'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-900/20 dark:text-amber-300'">

            <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" x-show="notification.type === 'success'" />

            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0" x-show="notification.type !== 'success'" />

            <p class="text-sm font-medium" x-text="notification.message"></p>

            <button type="button" @click="notification.show = false" class="ml-auto">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>

        {{-- Information Notice --}}
        <div
            class="flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-900 dark:bg-amber-900/20">
            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" />

            <div>
                <h3 class="text-sm font-semibold text-amber-900 dark:text-amber-300">
                    Inventory attention required
                </h3>
                <p class="mt-1 text-sm leading-6 text-amber-800 dark:text-amber-200">
                    Review materials below their minimum stock levels. Report shortages to the Business Owner
                    so they can review replenishment requirements and decide whether to create or update a Purchase Order.
                </p>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Alerts --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-purple-100 p-3 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                        <x-icon name="package" class="h-6 w-6" />
                    </div>
                    <span
                        class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                        Active
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">Total Alerts</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white" x-text="alerts.length"></h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Materials requiring attention</p>
            </div>

            {{-- Critical Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-red-100 p-3 text-red-700 dark:bg-red-900/40 dark:text-red-300">
                        <x-icon name="alert-octagon" class="h-6 w-6" />
                    </div>
                    <span
                        class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/30 dark:text-red-300">
                        Urgent
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">Critical Stock</p>
                <h2 class="mt-1 text-2xl font-bold text-red-600" x-text="criticalCount"></h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Materials currently out of stock</p>
            </div>

            {{-- Low Stock --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-amber-100 p-3 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                        <x-icon name="trending-down" class="h-6 w-6" />
                    </div>
                    <span
                        class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                        Attention
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">Low Stock</p>
                <h2 class="mt-1 text-2xl font-bold text-amber-600" x-text="lowStockCount"></h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Below minimum stock level</p>
            </div>

            {{-- Reported to Owner --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div class="rounded-xl bg-green-100 p-3 text-green-700 dark:bg-green-900/40 dark:text-green-300">
                        <x-icon name="send" class="h-6 w-6" />
                    </div>
                    <span
                        class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        Reported
                    </span>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">Reported to Owner</p>
                <h2 class="mt-1 text-2xl font-bold text-green-600" x-text="reportedCount"></h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Shortages already reported</p>
            </div>
        </div>

        {{-- Stock Alerts Table --}}
        <div
            class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

            {{-- Filters --}}
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Stock Alerts</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Review shortages and report them to the Business Owner.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input type="text" x-model="search" placeholder="Search materials..."
                                class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 focus:border-purple-500 focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white sm:w-56">
                        </div>

                        <select x-model="priorityFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            <option value="all">All Priorities</option>
                            <option value="Critical">Critical</option>
                            <option value="Low">Low</option>
                        </select>

                        <select x-model="reportFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-purple-500 focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            <option value="all">All Report Status</option>
                            <option value="reported">Reported</option>
                            <option value="not_reported">Not Reported</option>
                        </select>

                        <button type="button" @click="resetFilters()"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                            <x-icon name="rotate-ccw" class="h-4 w-4" />
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr
                            class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <th class="px-5 py-4">Material</th>
                            <th class="px-5 py-4">Current Stock</th>
                            <th class="px-5 py-4">Minimum Stock</th>
                            <th class="px-5 py-4">Shortage</th>
                            <th class="px-5 py-4">Priority</th>
                            <th class="px-5 py-4">Report Status</th>
                            <th class="px-5 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <template x-for="alert in filteredAlerts" :key="alert.id">
                            <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="alert.name">
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"
                                        x-text="alert.code + ' · ' + alert.category"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="text-sm font-bold text-gray-900 dark:text-white"
                                        x-text="formatQuantity(alert.quantity)"></span>
                                    <span class="ml-1 text-xs text-gray-500" x-text="alert.unit"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    <span x-text="formatQuantity(alert.minimum)"></span>
                                    <span class="ml-1 text-xs text-gray-500" x-text="alert.unit"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-red-600">
                                    <span x-text="formatQuantity(shortage(alert))"></span>
                                    <span class="ml-1 text-xs" x-text="alert.unit"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="priorityClass(alert)" x-text="getPriority(alert)"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span x-show="alert.reported"
                                        class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-300">
                                        <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                        Reported
                                    </span>

                                    <span x-show="!alert.reported"
                                        class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                        Not Reported
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <button type="button" @click="viewAlert(alert)"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 px-3 py-2 text-xs font-semibold text-purple-700 transition hover:bg-purple-50 dark:border-purple-800 dark:text-purple-300 dark:hover:bg-purple-900/30">
                                        <x-icon name="eye" class="h-4 w-4" />
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredAlerts.length === 0">
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div
                                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-700">
                                    <x-icon name="package-search" class="h-6 w-6" />
                                </div>
                                <p class="mt-3 text-sm font-semibold text-gray-900 dark:text-white">No stock alerts found
                                </p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="divide-y divide-gray-100 dark:divide-gray-700 md:hidden">
                <template x-for="alert in filteredAlerts" :key="alert.id">
                    <div class="space-y-4 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="alert.name"></p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"
                                    x-text="alert.code + ' · ' + alert.category"></p>
                            </div>

                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="priorityClass(alert)" x-text="getPriority(alert)"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Current Stock</p>
                                <p class="mt-1 text-sm font-bold text-gray-900 dark:text-white">
                                    <span x-text="formatQuantity(alert.quantity)"></span>
                                    <span x-text="alert.unit"></span>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Minimum Stock</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-200">
                                    <span x-text="formatQuantity(alert.minimum)"></span>
                                    <span x-text="alert.unit"></span>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Shortage</p>
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    <span x-text="formatQuantity(shortage(alert))"></span>
                                    <span x-text="alert.unit"></span>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Report Status</p>
                                <p class="mt-1 text-sm font-semibold"
                                    :class="alert.reported ? 'text-green-600' : 'text-gray-500'"
                                    x-text="alert.reported ? 'Reported' : 'Not Reported'"></p>
                            </div>
                        </div>

                        <button type="button" @click="viewAlert(alert)"
                            class="w-full rounded-lg border border-purple-200 px-3 py-2.5 text-sm font-semibold text-purple-700 transition hover:bg-purple-50 dark:border-purple-800 dark:text-purple-300 dark:hover:bg-purple-900/30">
                            View Details
                        </button>
                    </div>
                </template>

                <div x-show="filteredAlerts.length === 0"
                    class="px-5 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                    No stock alerts found.
                </div>
            </div>

            {{-- Table Footer --}}
            <div class="border-t border-gray-200 bg-gray-50 px-5 py-3 dark:border-gray-700 dark:bg-gray-900/30">
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Showing <span class="font-semibold" x-text="filteredAlerts.length"></span>
                    of <span class="font-semibold" x-text="alerts.length"></span> alerts
                </p>
            </div>
        </div>

        {{-- Replenishment Guidance --}}
        <div class="rounded-xl border border-purple-200 bg-purple-50 p-5 dark:border-purple-900 dark:bg-purple-900/20">
            <div class="flex items-start gap-3">
                <div class="rounded-lg bg-white p-2 text-purple-700 shadow-sm dark:bg-gray-800 dark:text-purple-300">
                    <x-icon name="info" class="h-5 w-5" />
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-purple-900 dark:text-purple-300">
                        Your Inventory Responsibility
                    </h3>
                    <p class="mt-1 text-sm leading-6 text-purple-800 dark:text-purple-200">
                        Monitor material availability and report shortages to the Business Owner.
                        The Business Owner reviews replenishment requirements, selects suppliers,
                        and manages Purchase Orders.
                    </p>
                </div>
            </div>
        </div>

        {{-- Alert Details Modal --}}
        <div x-show="showDetails" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4"
            @keydown.escape.window="showDetails = false" @click.self="showDetails = false">

            <div class="my-6 w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800"
                x-show="selectedAlert" x-transition>

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Stock Alert Details</h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Review material shortage information
                        </p>
                    </div>

                    <button type="button" @click="showDetails = false"
                        class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-700">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Modal Content --}}
                <div class="space-y-5 p-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white" x-text="selectedAlert?.name"></h4>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="selectedAlert ? priorityClass(selectedAlert) : ''"
                                x-text="selectedAlert ? getPriority(selectedAlert) : ''"></span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                            x-text="selectedAlert?.code + ' · ' + selectedAlert?.category"></p>
                    </div>

                    {{-- Stock Warning --}}
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-900/20">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-300">Stock Warning</p>
                        <p class="mt-2 text-sm leading-6 text-red-700 dark:text-red-200">
                            Current stock is below the required minimum level.
                            Please review this shortage and report it to the Business Owner.
                        </p>
                    </div>

                    {{-- Stock Information --}}
                    <div class="space-y-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Current Stock</span>
                            <span class="font-semibold text-gray-900 dark:text-white"
                                x-text="selectedAlert ? formatQuantity(selectedAlert.quantity) + ' ' + selectedAlert.unit : ''"></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Minimum Stock</span>
                            <span class="font-medium text-gray-900 dark:text-white"
                                x-text="selectedAlert ? formatQuantity(selectedAlert.minimum) + ' ' + selectedAlert.unit : ''"></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Target Stock</span>
                            <span class="font-medium text-gray-900 dark:text-white"
                                x-text="selectedAlert ? formatQuantity(selectedAlert.target) + ' ' + selectedAlert.unit : ''"></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Shortage Quantity</span>
                            <span class="font-semibold text-red-600"
                                x-text="selectedAlert ? formatQuantity(shortage(selectedAlert)) + ' ' + selectedAlert.unit : ''"></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Suggested Order</span>
                            <span class="font-semibold text-purple-700 dark:text-purple-300"
                                x-text="selectedAlert ? formatQuantity(suggestedQuantity(selectedAlert)) + ' ' + selectedAlert.unit : ''"></span>
                        </div>
                    </div>

                    {{-- Report Status --}}
                    <div x-show="selectedAlert?.reported"
                        class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-900 dark:bg-green-900/20">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-green-600 dark:text-green-400" />
                        <div>
                            <p class="text-sm font-semibold text-green-800 dark:text-green-300">
                                Reported to Business Owner
                            </p>
                            <p class="mt-1 text-xs text-green-700 dark:text-green-200">
                                This alert has been marked as reported in this demonstration.
                            </p>
                        </div>
                    </div>

                    <div x-show="!selectedAlert?.reported"
                        class="flex items-start gap-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-900/50">
                        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-purple-600 dark:text-purple-300" />
                        <p class="text-sm leading-6 text-gray-600 dark:text-gray-300">
                            Reporting this shortage informs the Business Owner that this material
                            needs attention. Purchasing decisions remain the Business Owner's responsibility.
                        </p>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div
                    class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 dark:border-gray-700 dark:bg-gray-900/30 sm:flex-row sm:justify-end">

                    <button type="button" @click="showDetails = false"
                        class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                        Close
                    </button>

                    <button type="button" x-show="selectedAlert && !selectedAlert.reported" @click="reportToOwner()"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700">
                        <x-icon name="send" class="h-4 w-4" />
                        Report to Owner
                    </button>

                    <button type="button" disabled x-show="selectedAlert && selectedAlert.reported"
                        class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-lg bg-green-100 px-5 py-2.5 text-sm font-semibold text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        <x-icon name="check-circle" class="h-4 w-4" />
                        Already Reported
                    </button>
                </div>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function employeeLowStockAlertsPage() {
            return {
                search: '',
                priorityFilter: 'all',
                reportFilter: 'all',
                showDetails: false,
                selectedAlert: null,

                notification: {
                    show: false,
                    message: '',
                    type: 'success',
                },

                // DEMONSTRATION DATA ONLY.
                // Replace with real inventory records from Laravel later.
                alerts: [{
                        id: 1,
                        code: 'MAT-002',
                        name: 'Polyester Thread',
                        category: 'Accessories',
                        quantity: 18,
                        minimum: 30,
                        target: 100,
                        unit: 'Cones',
                        reported: false,
                    },
                    {
                        id: 2,
                        code: 'MAT-003',
                        name: 'Metal Buttons',
                        category: 'Accessories',
                        quantity: 0,
                        minimum: 50,
                        target: 150,
                        unit: 'Pieces',
                        reported: false,
                    },
                ],

                get criticalCount() {
                    return this.alerts.filter(item => Number(item.quantity) <= 0).length;
                },

                get lowStockCount() {
                    return this.alerts.filter(item => Number(item.quantity) > 0).length;
                },

                get reportedCount() {
                    return this.alerts.filter(item => item.reported).length;
                },

                get filteredAlerts() {
                    const term = this.search.toLowerCase().trim();

                    return this.alerts.filter(item => {
                        const matchesSearch =
                            item.name.toLowerCase().includes(term) ||
                            item.code.toLowerCase().includes(term) ||
                            item.category.toLowerCase().includes(term);

                        const matchesPriority =
                            this.priorityFilter === 'all' ||
                            this.getPriority(item) === this.priorityFilter;

                        const matchesReportStatus =
                            this.reportFilter === 'all' ||
                            (this.reportFilter === 'reported' && item.reported) ||
                            (this.reportFilter === 'not_reported' && !item.reported);

                        return matchesSearch && matchesPriority && matchesReportStatus;
                    });
                },

                getPriority(item) {
                    return Number(item.quantity) <= 0 ? 'Critical' : 'Low';
                },

                priorityClass(item) {
                    return Number(item.quantity) <= 0 ?
                        'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' :
                        'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300';
                },

                shortage(item) {
                    return Math.max(0, Number(item.minimum) - Number(item.quantity));
                },

                suggestedQuantity(item) {
                    return Math.max(0, Number(item.target) - Number(item.quantity));
                },

                formatQuantity(value) {
                    return Number(value || 0).toLocaleString(undefined, {
                        maximumFractionDigits: 2,
                    });
                },

                viewAlert(alert) {
                    this.selectedAlert = alert;
                    this.showDetails = true;
                },

                reportToOwner() {
                    if (!this.selectedAlert || this.selectedAlert.reported) {
                        return;
                    }

                    // UI demonstration only.
                    // This does not yet save a report or notify the Business Owner.
                    const materialName = this.selectedAlert.name;

                    this.selectedAlert.reported = true;
                    this.showDetails = false;
                    this.selectedAlert = null;

                    this.notify(
                        `${materialName} has been marked as reported to the Business Owner.`,
                        'success'
                    );
                },

                notify(message, type = 'success') {
                    this.notification.message = message;
                    this.notification.type = type;
                    this.notification.show = true;
                },

                resetFilters() {
                    this.search = '';
                    this.priorityFilter = 'all';
                    this.reportFilter = 'all';
                },

                exportAlerts() {
                    const headers = [
                        'Material Code',
                        'Material Name',
                        'Category',
                        'Current Stock',
                        'Minimum Stock',
                        'Shortage',
                        'Priority',
                        'Suggested Order',
                        'Unit',
                        'Report Status',
                    ];

                    const rows = this.filteredAlerts.map(item => [
                        item.code,
                        item.name,
                        item.category,
                        item.quantity,
                        item.minimum,
                        this.shortage(item),
                        this.getPriority(item),
                        this.suggestedQuantity(item),
                        item.unit,
                        item.reported ? 'Reported' : 'Not Reported',
                    ]);

                    const csv = [headers, ...rows]
                        .map(row =>
                            row.map(value =>
                                `"${String(value).replace(/"/g, '""')}"`
                            ).join(',')
                        )
                        .join('\n');

                    const blob = new Blob([csv], {
                        type: 'text/csv;charset=utf-8;',
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'low-stock-alerts.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
@endsection
