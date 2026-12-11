@extends('layouts.app')

@section('title', 'Employees')

@section('content')

    @php
        // Sample data for the employee page design.
        // Replace this with database data when backend integration is ready.
        $employees = [
            [
                'id' => 1,
                'employee_code' => 'EMP-0001',
                'name' => 'Aung Aung',
                'email' => 'aung@example.com',
                'phone' => '09 123 456 789',
                'role' => 'Production & Inventory Manager',
                'joined_date' => '2026-10-15',
                'status' => 'Active',
            ],
            [
                'id' => 2,
                'employee_code' => 'EMP-0002',
                'name' => 'Su Su',
                'email' => 'susu@example.com',
                'phone' => '09 234 567 890',
                'role' => 'Production & Inventory Manager',
                'joined_date' => '2026-11-02',
                'status' => 'Active',
            ],
            [
                'id' => 3,
                'employee_code' => 'EMP-0003',
                'name' => 'Mg Mg',
                'email' => 'mgmg@example.com',
                'phone' => '09 345 678 901',
                'role' => 'Production & Inventory Manager',
                'joined_date' => '2026-11-20',
                'status' => 'Inactive',
            ],
        ];
    @endphp

    <div x-data="employeePage(@js($employees))" class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Employees</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage your business employees and their assigned roles.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="showJoinInfo = true"
                    class="inline-flex items-center gap-2 rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Employee
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Employees</p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-900" x-text="employees.length"></h3>
                    </div>
                    <div class="rounded-xl bg-purple-100 p-3 text-purple-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">All registered employees</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Active Employees</p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-900"
                            x-text="employees.filter(e => e.status === 'Active').length"></h3>
                    </div>
                    <div class="rounded-xl bg-green-100 p-3 text-green-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Currently active members</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Inactive Employees</p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-900"
                            x-text="employees.filter(e => e.status === 'Inactive').length"></h3>
                    </div>
                    <div class="rounded-xl bg-amber-100 p-3 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Currently inactive members</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Assigned Managers</p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-900"
                            x-text="employees.filter(e => e.role === 'Production & Inventory Manager').length"></h3>
                    </div>
                    <div class="rounded-xl bg-blue-100 p-3 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m12 10a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Production & inventory managers</p>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <!-- Table Header -->
            <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Employee Directory</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            View and manage your business employees.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <!-- Search -->
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z" />
                            </svg>
                            <input type="text" x-model="search" placeholder="Search employees..."
                                class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100 sm:w-64">
                        </div>

                        <!-- Status Filter -->
                        <select x-model="statusFilter"
                            class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="All">All Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>

                        <!-- Role Filter -->
                        <select x-model="roleFilter"
                            class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="All">All Roles</option>
                            <option value="Production & Inventory Manager">
                                Production & Inventory Manager
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Employee</th>
                            <th class="px-6 py-4">Employee Code</th>
                            <th class="px-6 py-4">Contact</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Joined Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="employee in filteredEmployees" :key="employee.id">
                            <tr class="transition hover:bg-slate-50/70">

                                <!-- Employee -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-700"
                                            x-text="getInitials(employee.name)">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800" x-text="employee.name"></p>
                                            <p class="mt-0.5 text-xs text-slate-400" x-text="employee.email"></p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Employee Code -->
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-slate-600"
                                        x-text="employee.employee_code"></span>
                                </td>

                                <!-- Contact -->
                                <td class="px-6 py-4">
                                    <span class="text-sm text-slate-600" x-text="employee.phone"></span>
                                </td>

                                <!-- Role -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-lg bg-purple-50 px-2.5 py-1.5 text-xs font-medium text-purple-700"
                                        x-text="employee.role"></span>
                                </td>

                                <!-- Joined Date -->
                                <td class="px-6 py-4">
                                    <span class="text-sm text-slate-600" x-text="formatDate(employee.joined_date)"></span>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="employee.status === 'Active' ?
                                            'bg-green-50 text-green-700' :
                                            'bg-slate-100 text-slate-600'">
                                        <span class="h-1.5 w-1.5 rounded-full"
                                            :class="employee.status === 'Active' ? 'bg-green-500' : 'bg-slate-400'"></span>
                                        <span x-text="employee.status"></span>
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="viewEmployee(employee)" title="View employee"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-purple-50 hover:text-purple-700">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <button type="button" @click="editEmployee(employee)" title="Edit employee"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <button type="button" @click="confirmRemove(employee)" title="Remove employee"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <!-- Empty State -->
                        <tr x-show="filteredEmployees.length === 0">
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-sm font-semibold text-slate-800">No employees found</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Try changing your search or filter criteria.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="border-t border-slate-200 px-5 py-4 sm:px-6">
                <p class="text-sm text-slate-500">
                    Showing
                    <span class="font-semibold text-slate-700" x-text="filteredEmployees.length"></span>
                    of
                    <span class="font-semibold text-slate-700" x-text="employees.length"></span>
                    employees
                </p>
            </div>
        </div>

        <!-- View Employee Modal -->
        <div x-show="showViewModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showViewModal = false" @keydown.escape.window="showViewModal = false">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl" x-show="showViewModal" x-transition>
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Employee Details</h3>
                        <p class="mt-1 text-sm text-slate-500">Employee information and membership.</p>
                    </div>
                    <button type="button" @click="showViewModal = false"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                        <span class="text-xl">&times;</span>
                    </button>
                </div>

                <div class="space-y-5 p-6" x-if="selectedEmployee">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-purple-100 text-lg font-bold text-purple-700"
                            x-text="getInitials(selectedEmployee.name)"></div>
                        <div>
                            <h4 class="font-bold text-slate-900" x-text="selectedEmployee.name"></h4>
                            <p class="text-sm text-slate-500" x-text="selectedEmployee.employee_code"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">Email Address</p>
                            <p class="mt-1 break-all text-sm text-slate-800" x-text="selectedEmployee.email"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">Phone Number</p>
                            <p class="mt-1 text-sm text-slate-800" x-text="selectedEmployee.phone"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">Assigned Role</p>
                            <p class="mt-1 text-sm text-slate-800" x-text="selectedEmployee.role"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">Joined Date</p>
                            <p class="mt-1 text-sm text-slate-800" x-text="formatDate(selectedEmployee.joined_date)"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase text-slate-400">Membership Status</p>
                            <p class="mt-1 text-sm font-semibold"
                                :class="selectedEmployee.status === 'Active' ? 'text-green-600' : 'text-slate-500'"
                                x-text="selectedEmployee.status"></p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                    <button type="button" @click="showViewModal = false"
                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Edit Employee Modal -->
        <div x-show="showEditModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showEditModal = false" @keydown.escape.window="showEditModal = false">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl" x-show="showEditModal" x-transition>
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-lg font-bold text-slate-900">Edit Employee</h3>
                    <p class="mt-1 text-sm text-slate-500">Update employee membership information.</p>
                </div>

                <form @submit.prevent="saveEmployee()" class="space-y-5 p-6">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Employee Name</label>
                        <input type="text" x-model="editForm.name" disabled
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-500">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Employee Role</label>
                        <select x-model="editForm.role"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="Production & Inventory Manager">
                                Production & Inventory Manager
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Membership Status</label>
                        <select x-model="editForm.status"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button type="button" @click="showEditModal = false"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Remove Confirmation Modal -->
        <div x-show="showRemoveModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showRemoveModal = false" @keydown.escape.window="showRemoveModal = false">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" x-show="showRemoveModal" x-transition>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-slate-900">Remove Employee?</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Are you sure you want to remove
                    <span class="font-semibold text-slate-800" x-text="selectedEmployee?.name"></span>
                    from your employee list?
                </p>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showRemoveModal = false"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="button" @click="removeEmployee()"
                        class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                        Remove Employee
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Employee Information Modal -->
        <div x-show="showJoinInfo" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showJoinInfo = false" @keydown.escape.window="showJoinInfo = false">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" x-show="showJoinInfo" x-transition>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 text-purple-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-slate-900">Add an Employee</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Employees must register their own accounts and submit a request to join your business.
                    You can review and approve their requests from the Join Requests page.
                </p>

                <div class="mt-6 flex justify-end">
                    <button type="button" @click="showJoinInfo = false"
                        class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                        Got it
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script>
        function employeePage(initialEmployees) {
            return {
                employees: initialEmployees,

                search: '',
                statusFilter: 'All',
                roleFilter: 'All',

                showViewModal: false,
                showEditModal: false,
                showRemoveModal: false,
                showJoinInfo: false,

                selectedEmployee: null,

                editForm: {
                    id: null,
                    name: '',
                    role: '',
                    status: '',
                },

                get filteredEmployees() {
                    return this.employees.filter(employee => {
                        const searchText = this.search.toLowerCase();

                        const matchesSearch =
                            employee.name.toLowerCase().includes(searchText) ||
                            employee.email.toLowerCase().includes(searchText) ||
                            employee.employee_code.toLowerCase().includes(searchText);

                        const matchesStatus =
                            this.statusFilter === 'All' ||
                            employee.status === this.statusFilter;

                        const matchesRole =
                            this.roleFilter === 'All' ||
                            employee.role === this.roleFilter;

                        return matchesSearch && matchesStatus && matchesRole;
                    });
                },

                getInitials(name) {
                    return name
                        .split(' ')
                        .filter(part => part.length > 0)
                        .map(part => part[0])
                        .slice(0, 2)
                        .join('')
                        .toUpperCase();
                },

                formatDate(date) {
                    if (!date) return '-';

                    return new Date(date + 'T00:00:00').toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    });
                },

                viewEmployee(employee) {
                    this.selectedEmployee = employee;
                    this.showViewModal = true;
                },

                editEmployee(employee) {
                    this.selectedEmployee = employee;

                    this.editForm = {
                        id: employee.id,
                        name: employee.name,
                        role: employee.role,
                        status: employee.status,
                    };

                    this.showEditModal = true;
                },

                saveEmployee() {
                    const employee = this.employees.find(
                        item => item.id === this.editForm.id
                    );

                    if (!employee) return;

                    employee.role = this.editForm.role;
                    employee.status = this.editForm.status;

                    this.showEditModal = false;
                },

                confirmRemove(employee) {
                    this.selectedEmployee = employee;
                    this.showRemoveModal = true;
                },

                removeEmployee() {
                    if (!this.selectedEmployee) return;

                    this.employees = this.employees.filter(
                        employee => employee.id !== this.selectedEmployee.id
                    );

                    this.selectedEmployee = null;
                    this.showRemoveModal = false;
                },
            };
        }
    </script>

@endsection
