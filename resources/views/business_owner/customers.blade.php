@extends('layouts.app')

@section('content')
    <div x-data="customersPage()" class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage your business customers and their contact information.
                </p>
            </div>

            <button @click="openAddModal()"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800">
                <span class="text-lg">+</span>
                Add Customer
            </button>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Customers</p>
                    <div class="rounded-xl bg-purple-100 p-2.5 text-purple-700">👥</div>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900" x-text="customers.length"></h2>
                <p class="mt-1 text-xs text-gray-500">Registered customers</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Active Customers</p>
                    <div class="rounded-xl bg-green-100 p-2.5 text-green-700">✓</div>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900" x-text="activeCount"></h2>
                <p class="mt-1 text-xs text-gray-500">Currently active</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Inactive Customers</p>
                    <div class="rounded-xl bg-gray-100 p-2.5 text-gray-600">−</div>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900" x-text="inactiveCount"></h2>
                <p class="mt-1 text-xs text-gray-500">Currently inactive</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">New This Month</p>
                    <div class="rounded-xl bg-blue-100 p-2.5 text-blue-700">↗</div>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900" x-text="newThisMonth"></h2>
                <p class="mt-1 text-xs text-gray-500">Recently registered</p>
            </div>

        </div>

        {{-- CUSTOMER LIST --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Customer List</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            View and manage your registered customers.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <input type="text" x-model="search" placeholder="Search customers..."
                                class="w-full rounded-xl border border-gray-300 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100 sm:w-64">
                            <span class="absolute left-3 top-2.5 text-gray-400">⌕</span>
                        </div>

                        <select x-model="statusFilter"
                            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Phone Number</th>
                            <th class="px-6 py-4 font-semibold">Customer Company</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Joined Date</th>
                            <th class="px-6 py-4 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <template x-for="customer in filteredCustomers" :key="customer.id">
                            <tr class="transition hover:bg-purple-50/30">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 font-bold text-purple-700"
                                            x-text="customer.name.charAt(0).toUpperCase()">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900" x-text="customer.name"></p>
                                            <p class="text-xs text-gray-500" x-text="customer.code || 'No customer code'">
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-800" x-text="customer.phone"></td>

                                <td class="px-6 py-4 text-sm text-gray-700" x-text="customer.business || '-'"></td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="customer.status === 'active' ?
                                            'bg-green-100 text-green-700' :
                                            'bg-gray-100 text-gray-600'"
                                        x-text="customer.status.charAt(0).toUpperCase() + customer.status.slice(1)">
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600" x-text="customer.joined"></td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button @click="viewCustomer(customer)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-50">
                                            View
                                        </button>
                                        <button @click="editCustomer(customer)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                            Edit
                                        </button>
                                        <button @click="deleteCustomer(customer.id)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            Delete
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        </template>

                        <tr x-show="filteredCustomers.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="font-semibold text-gray-700">No customers found</p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Add a customer to get started.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-6 py-4 text-sm text-gray-500">
                Showing
                <span class="font-semibold text-gray-900" x-text="filteredCustomers.length"></span>
                customers
            </div>
        </div>

        {{-- ADD / EDIT MODAL --}}
        <div x-show="showFormModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/50 p-4"
            @keydown.escape.window="showFormModal = false">

            <div @click.outside="showFormModal = false"
                class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900"
                            x-text="editingId ? 'Edit Customer' : 'Add New Customer'"></h2>
                        <p class="mt-1 text-sm text-gray-500">Enter customer information below.</p>
                    </div>
                    <button @click="showFormModal = false"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">✕</button>
                </div>

                <form @submit.prevent="saveCustomer()" class="space-y-5 p-6">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Customer Name *</label>
                        <input type="text" x-model="form.name" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Customer Code</label>
                        <input type="text" x-model="form.code" placeholder="e.g. CUS-001"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Phone Number *</label>
                        <input type="tel" x-model="form.phone" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Customer Company</label>
                        <input type="text" x-model="form.business"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Status</label>
                        <select x-model="form.status"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                        <button type="button" @click="showFormModal = false"
                            class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" :disabled="savingCustomer"
                            :class="savingCustomer ? 'cursor-not-allowed opacity-60' : ''"
                            class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            <span x-text="savingCustomer ? 'Saving...' : 'Save Customer'"></span>
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- VIEW MODAL --}}
        <div x-show="showViewModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/50 p-4">

            <div @click.outside="showViewModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">

                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Customer Details</h2>
                    <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-700">✕</button>
                </div>

                <div class="mt-6 space-y-4" x-show="selectedCustomer">
                    <template
                        x-for="field in [
                            { label: 'Customer Name', key: 'name' },
                            { label: 'Customer Code', key: 'code' },
                            { label: 'Phone Number', key: 'phone' },
                            { label: 'Business / Company', key: 'business' },
                            { label: 'Status', key: 'status' },
                            { label: 'Joined Date', key: 'joined' }
                        ]"
                        :key="field.key">

                        <div class="flex justify-between gap-4 border-b border-gray-100 pb-3 text-sm">
                            <span class="text-gray-500" x-text="field.label"></span>
                            <span class="font-semibold text-gray-900" x-text="selectedCustomer[field.key] || '-'"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- TOAST --}}
        <div x-show="toast.show" x-transition x-cloak
            class="fixed bottom-6 right-6 z-[60] rounded-xl bg-gray-900 px-5 py-3 text-sm font-medium text-white shadow-xl"
            x-text="toast.message">
        </div>

    </div>

    <script>
        function customersPage() {
            return {
                search: '',
                statusFilter: 'all',
                showFormModal: false,
                showViewModal: false,
                editingId: null,
                selectedCustomer: null,

                toast: {
                    show: false,
                    message: ''
                },

                // Empty list: no demo records.
        customers: [],
        businesses: [],
        customersUrl: @js(route('customers.index')),
        storeCustomerUrl: @js(route('customers.store')),
        updateCustomerUrlTemplate: @js(route('customers.update', ['id' => '__ID__'])),
        deleteCustomerUrlTemplate: @js(route('customers.destroy', ['id' => '__ID__'])),
        csrfToken: @js(csrf_token()),
        savingCustomer: false,

                form: {
                    name: '',
                    code: '',
                    phone: '',
                    business: '',
                    business_id: '',
                    status: 'active',
                },

                async init() {
                    await this.loadCustomers();
                },

                async loadCustomers() {
                    try {
                        const response = await fetch(this.customersUrl, {
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Unable to load customers.');
                        }

                        this.customers = result.data || [];
                        this.businesses = result.businesses || [];
                    } catch (error) {
                        this.showToast(error.message || 'Unable to load customers.');
                    }
                },

                get filteredCustomers() {
                    return this.customers.filter(customer => {
                        const query = this.search.toLowerCase();

                        const matchesSearch = [
                            customer.name,
                            customer.code || '',
                            customer.phone,
                            customer.business || '',
                        ].some(value => String(value).toLowerCase().includes(query));

                        const matchesStatus = this.statusFilter === 'all' ||
                            customer.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                get activeCount() {
                    return this.customers.filter(c => c.status === 'active').length;
                },

                get inactiveCount() {
                    return this.customers.filter(c => c.status === 'inactive').length;
                },

                get newThisMonth() {
                    const now = new Date();

                    return this.customers.filter(c => {
                        const date = new Date(c.joined);

                        return date.getMonth() === now.getMonth() &&
                            date.getFullYear() === now.getFullYear();
                    }).length;
                },

                resetForm() {
                    this.form = {
                        name: '',
                        code: '',
                        phone: '',
                        business: '',
                        business_id: this.businesses.length === 1 ? String(this.businesses[0].id) : '',
                        status: 'active',
                    };

                    this.editingId = null;
                },

                openAddModal() {
                    this.resetForm();
                    this.showFormModal = true;
                },

                editCustomer(customer) {
                    this.editingId = customer.id;

                    this.form = {
                        name: customer.name,
                        code: customer.code || '',
                        phone: customer.phone,
                        business: customer.business || '',
                        business_id: String(customer.business_id),
                        status: customer.status,
                    };

                    this.showFormModal = true;
                },

                viewCustomer(customer) {
                    this.selectedCustomer = customer;
                    this.showViewModal = true;
                },

                async saveCustomer() {
                    if (this.savingCustomer) return;

                    this.savingCustomer = true;

                    try {
                        const isEditing = Boolean(this.editingId);
                        const url = isEditing
                            ? this.updateCustomerUrlTemplate.replace('__ID__', encodeURIComponent(this.editingId))
                            : this.storeCustomerUrl;
                        const response = await fetch(url, {
                            method: isEditing ? 'PUT' : 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                customer_name: this.form.name.trim(),
                                customer_code: this.form.code.trim() || null,
                                company_name: this.form.business.trim() || null,
                                phone: this.form.phone.trim() || null,
                                status: this.form.status,
                            }),
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            const validationMessage = Object.values(result.errors || {}).flat()[0];
                            throw new Error(validationMessage || result.message || 'Unable to save customer.');
                        }

                        if (isEditing) {
                            const index = this.customers.findIndex(customer => customer.id === this.editingId);
                            if (index !== -1) this.customers.splice(index, 1, result.data);
                        } else {
                            this.customers.unshift(result.data);
                        }

                        this.showToast(result.message || 'Customer saved successfully.');
                        this.showFormModal = false;
                        this.resetForm();
                    } catch (error) {
                        this.showToast(error.message || 'Unable to save customer.');
                    } finally {
                        this.savingCustomer = false;
                    }
                },

                async deleteCustomer(id) {
                    if (!confirm('Are you sure you want to delete this customer?')) {
                        return;
                    }

                    try {
                        const url = this.deleteCustomerUrlTemplate.replace('__ID__', encodeURIComponent(id));
                        const response = await fetch(url, {
                            method: 'DELETE',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Unable to delete customer.');
                        }

                        this.customers = this.customers.filter(customer => customer.id !== id);
                        this.showToast(result.message || 'Customer deleted successfully.');
                    } catch (error) {
                        this.showToast(error.message || 'Unable to delete customer.');
                    }
                },

                showToast(message) {
                    this.toast.message = message;
                    this.toast.show = true;

                    setTimeout(() => {
                        this.toast.show = false;
                    }, 2500);
                },
            };
        }
    </script>
@endsection
