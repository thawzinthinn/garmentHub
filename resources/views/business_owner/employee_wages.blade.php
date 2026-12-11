@extends('layouts.app')

@section('title', 'Employee Wages')

@section('content')

    @php
        $wages = [
            [
                'id' => 1,
                'employee_code' => 'EMP-0001',
                'name' => 'Aung Aung',
                'email' => 'aung@example.com',
                'role' => 'Production & Inventory Manager',
                'basic_salary' => 650000,
                'allowances' => 50000,
                'deductions' => 20000,
                'payment_month' => 'December 2026',
                'payment_date' => '2026-12-05',
                'payment_method' => 'Bank Transfer',
                'reference' => 'PAY-2026-001',
                'status' => 'Paid',
            ],
            [
                'id' => 2,
                'employee_code' => 'EMP-0002',
                'name' => 'Su Su',
                'email' => 'susu@example.com',
                'role' => 'Production & Inventory Manager',
                'basic_salary' => 600000,
                'allowances' => 40000,
                'deductions' => 0,
                'payment_month' => 'December 2026',
                'payment_date' => null,
                'payment_method' => 'Bank Transfer',
                'reference' => '',
                'status' => 'Pending',
            ],
            [
                'id' => 3,
                'employee_code' => 'EMP-0003',
                'name' => 'Mg Mg',
                'email' => 'mgmg@example.com',
                'role' => 'Production & Inventory Manager',
                'basic_salary' => 550000,
                'allowances' => 30000,
                'deductions' => 10000,
                'payment_month' => 'December 2026',
                'payment_date' => null,
                'payment_method' => 'Cash',
                'reference' => '',
                'status' => 'Pending',
            ],
        ];
    @endphp

    <div x-data="employeeWagesPage(@js($wages))" class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Employee Wages</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage employee salaries, allowances, deductions and payments.
                </p>
            </div>

            <button type="button" @click="exportReport()"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z" />
                </svg>
                Export Report
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Employees</p>
                <h3 class="mt-2 text-2xl font-bold text-slate-900" x-text="wages.length"></h3>
                <p class="mt-3 text-xs text-slate-400">Employees with salary records</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Monthly Wages</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900" x-text="formatMoney(totalWages)"></h3>
                <p class="mt-3 text-xs text-slate-400">Total net salary for this month</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Paid This Month</p>
                <h3 class="mt-2 text-xl font-bold text-green-700" x-text="formatMoney(paidAmount)"></h3>
                <p class="mt-3 text-xs text-slate-400">Successfully paid salaries</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Pending Payments</p>
                <h3 class="mt-2 text-xl font-bold text-amber-600" x-text="formatMoney(pendingAmount)"></h3>
                <p class="mt-3 text-xs text-slate-400">Salaries awaiting payment</p>
            </div>

        </div>

        <!-- Payroll Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Monthly Payroll</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Review employee salaries and payment status.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input type="text" x-model="search" placeholder="Search employee..."
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100 sm:w-56">

                        <select x-model="statusFilter"
                            class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-purple-500">
                            <option value="All">All Status</option>
                            <option value="Paid">Paid</option>
                            <option value="Pending">Pending</option>
                        </select>

                        <select x-model="monthFilter"
                            class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-purple-500">
                            <option value="All">All Months</option>
                            <option value="December 2026">December 2026</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left">
                    <thead class="bg-slate-50">
                        <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Employee</th>
                            <th class="px-6 py-4">Basic Salary</th>
                            <th class="px-6 py-4">Allowances</th>
                            <th class="px-6 py-4">Deductions</th>
                            <th class="px-6 py-4">Net Salary</th>
                            <th class="px-6 py-4">Payment Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="wage in filteredWages" :key="wage.id">
                            <tr class="transition hover:bg-slate-50/70">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-700"
                                            x-text="getInitials(wage.name)">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800" x-text="wage.name"></p>
                                            <p class="mt-0.5 text-xs text-slate-400" x-text="wage.employee_code"></p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600" x-text="formatMoney(wage.basic_salary)"></td>
                                <td class="px-6 py-4 text-sm text-green-600" x-text="'+' + formatMoney(wage.allowances)">
                                </td>
                                <td class="px-6 py-4 text-sm text-red-600" x-text="'-' + formatMoney(wage.deductions)"></td>
                                <td class="px-6 py-4 text-sm font-bold text-slate-900"
                                    x-text="formatMoney(netSalary(wage))"></td>
                                <td class="px-6 py-4 text-sm text-slate-600"
                                    x-text="wage.payment_date ? formatDate(wage.payment_date) : '-'"></td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                        :class="wage.status === 'Paid' ? 'bg-green-50 text-green-700' :
                                            'bg-amber-50 text-amber-700'"
                                        x-text="wage.status">
                                    </span>
                                </td>

                                <!-- Action Buttons -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <button type="button" @click="viewWage(wage)"
                                            class="rounded-lg border border-purple-200 bg-purple-50 px-3 py-2 text-xs font-semibold text-purple-700 transition hover:bg-purple-100">
                                            View
                                        </button>

                                        <button type="button" @click="openPayment(wage)"
                                            :disabled="wage.status === 'Paid'"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold transition"
                                            :class="wage.status === 'Paid' ?
                                                'cursor-not-allowed bg-slate-100 text-slate-400' :
                                                'bg-green-600 text-white hover:bg-green-700'">
                                            <span x-text="wage.status === 'Paid' ? 'Paid' : 'Pay Now'"></span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredWages.length === 0">
                            <td colspan="8" class="px-6 py-14 text-center">
                                <h3 class="text-sm font-semibold text-slate-800">No payroll records found</h3>
                                <p class="mt-1 text-sm text-slate-500">Try changing your search or filters.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 sm:px-6">
                <p class="text-sm text-slate-500">
                    Showing
                    <span class="font-semibold text-slate-700" x-text="filteredWages.length"></span>
                    of
                    <span class="font-semibold text-slate-700" x-text="wages.length"></span>
                    payroll records
                </p>
            </div>
        </div>

        <!-- Salary Details Modal -->
        <div x-show="showDetailsModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showDetailsModal = false" @keydown.escape.window="showDetailsModal = false">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl" x-show="showDetailsModal" x-transition>

                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Salary Details</h3>
                        <p class="mt-1 text-sm text-slate-500">Employee payroll information.</p>
                    </div>
                    <button type="button" @click="showDetailsModal = false"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100">
                        <span class="text-xl">&times;</span>
                    </button>
                </div>

                <template x-if="selectedWage">
                    <div class="space-y-5 p-6">
                        <div>
                            <p class="font-bold text-slate-900" x-text="selectedWage.name"></p>
                            <p class="text-sm text-slate-500" x-text="selectedWage.employee_code"></p>
                            <p class="mt-1 text-xs text-slate-400" x-text="selectedWage.role"></p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <div class="flex justify-between py-2 text-sm">
                                <span class="text-slate-500">Basic Salary</span>
                                <span class="font-medium text-slate-800"
                                    x-text="formatMoney(selectedWage.basic_salary)"></span>
                            </div>
                            <div class="flex justify-between py-2 text-sm">
                                <span class="text-slate-500">Allowances</span>
                                <span class="font-medium text-green-600"
                                    x-text="'+' + formatMoney(selectedWage.allowances)"></span>
                            </div>
                            <div class="flex justify-between py-2 text-sm">
                                <span class="text-slate-500">Deductions</span>
                                <span class="font-medium text-red-600"
                                    x-text="'-' + formatMoney(selectedWage.deductions)"></span>
                            </div>
                            <div class="mt-2 flex justify-between border-t border-slate-200 pt-4">
                                <span class="font-bold text-slate-900">Net Salary</span>
                                <span class="font-bold text-purple-700"
                                    x-text="formatMoney(netSalary(selectedWage))"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-slate-400">Payment Month</p>
                                <p class="mt-1 font-medium text-slate-800" x-text="selectedWage.payment_month"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Payment Status</p>
                                <p class="mt-1 font-semibold"
                                    :class="selectedWage.status === 'Paid' ? 'text-green-600' : 'text-amber-600'"
                                    x-text="selectedWage.status"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Payment Method</p>
                                <p class="mt-1 font-medium text-slate-800" x-text="selectedWage.payment_method"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Reference Number</p>
                                <p class="mt-1 font-medium text-slate-800" x-text="selectedWage.reference || '-'"></p>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                    <button type="button" @click="showDetailsModal = false"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Record Payment Modal -->
        <div x-show="showPaymentModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="showPaymentModal = false" @keydown.escape.window="showPaymentModal = false">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl" x-show="showPaymentModal" x-transition>

                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-lg font-bold text-slate-900">Record Salary Payment</h3>
                    <p class="mt-1 text-sm text-slate-500">Record a payment for this employee.</p>
                </div>

                <form @submit.prevent="submitPayment()" class="space-y-4 p-6">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Employee</label>
                        <input type="text" :value="selectedWage?.name || ''" disabled
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-500">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Payment Month</label>
                        <input type="text" :value="selectedWage?.payment_month || ''" disabled
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-500">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Payment Amount (MMK)</label>
                        <input type="number" x-model.number="paymentForm.amount" min="1" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <!-- Payment Date: Today or Future Only -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Payment Date</label>
                        <input type="date" x-model="paymentForm.payment_date" :min="today" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                        <p class="mt-1 text-xs text-slate-400">
                            You can select today or a future date only.
                        </p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Payment Method</label>
                        <select x-model="paymentForm.payment_method" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                            <option value="">Select payment method</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Mobile Payment">Mobile Payment</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Reference Number</label>
                        <input type="text" x-model="paymentForm.reference" placeholder="Enter transaction reference"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button type="button" @click="showPaymentModal = false"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-800">
                            Confirm Payment
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <script>
        function employeeWagesPage(initialWages) {
            return {
                wages: initialWages,

                search: '',
                statusFilter: 'All',
                monthFilter: 'All',

                showDetailsModal: false,
                showPaymentModal: false,
                selectedWage: null,

                // Local date avoids UTC date shifting.
                today: new Date(
                    new Date().getTime() - new Date().getTimezoneOffset() * 60000
                ).toISOString().slice(0, 10),

                paymentForm: {
                    amount: '',
                    payment_date: '',
                    payment_method: '',
                    reference: '',
                },

                get filteredWages() {
                    return this.wages.filter(wage => {
                        const term = this.search.toLowerCase();

                        const matchesSearch =
                            wage.name.toLowerCase().includes(term) ||
                            wage.employee_code.toLowerCase().includes(term);

                        const matchesStatus =
                            this.statusFilter === 'All' ||
                            wage.status === this.statusFilter;

                        const matchesMonth =
                            this.monthFilter === 'All' ||
                            wage.payment_month === this.monthFilter;

                        return matchesSearch && matchesStatus && matchesMonth;
                    });
                },

                netSalary(wage) {
                    return Number(wage.basic_salary) +
                        Number(wage.allowances) -
                        Number(wage.deductions);
                },

                get totalWages() {
                    return this.wages.reduce(
                        (total, wage) => total + this.netSalary(wage), 0
                    );
                },

                get paidAmount() {
                    return this.wages
                        .filter(wage => wage.status === 'Paid')
                        .reduce((total, wage) => total + this.netSalary(wage), 0);
                },

                get pendingAmount() {
                    return this.wages
                        .filter(wage => wage.status === 'Pending')
                        .reduce((total, wage) => total + this.netSalary(wage), 0);
                },

                formatMoney(amount) {
                    return 'MMK ' + Number(amount || 0).toLocaleString('en-US');
                },

                formatDate(date) {
                    if (!date) return '-';

                    return new Date(date + 'T00:00:00').toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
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

                viewWage(wage) {
                    this.selectedWage = wage;
                    this.showDetailsModal = true;
                },

                openPayment(wage) {
                    if (wage.status === 'Paid') return;

                    this.selectedWage = wage;

                    this.paymentForm = {
                        amount: this.netSalary(wage),
                        payment_date: this.today,
                        payment_method: wage.payment_method || '',
                        reference: '',
                    };

                    this.showPaymentModal = true;
                },

                submitPayment() {
                    if (!this.selectedWage) return;

                    // Prevent past dates even if the browser input is bypassed.
                    if (
                        !this.paymentForm.payment_date ||
                        this.paymentForm.payment_date < this.today
                    ) {
                        alert('Payment date cannot be earlier than today.');
                        return;
                    }

                    if (Number(this.paymentForm.amount) <= 0) {
                        alert('Please enter a valid payment amount.');
                        return;
                    }

                    if (!this.paymentForm.payment_method) {
                        alert('Please select a payment method.');
                        return;
                    }

                    this.selectedWage.status = 'Paid';
                    this.selectedWage.payment_date = this.paymentForm.payment_date;
                    this.selectedWage.payment_method = this.paymentForm.payment_method;
                    this.selectedWage.reference = this.paymentForm.reference;

                    this.showPaymentModal = false;
                    this.selectedWage = null;
                },

                exportReport() {
                    const headers = [
                        'Employee Code',
                        'Employee Name',
                        'Basic Salary',
                        'Allowances',
                        'Deductions',
                        'Net Salary',
                        'Payment Month',
                        'Payment Status',
                    ];

                    const rows = this.filteredWages.map(wage => [
                        wage.employee_code,
                        wage.name,
                        wage.basic_salary,
                        wage.allowances,
                        wage.deductions,
                        this.netSalary(wage),
                        wage.payment_month,
                        wage.status,
                    ]);

                    const csv = [headers, ...rows]
                        .map(row => row.map(value =>
                            '"' + String(value).replaceAll('"', '""') + '"'
                        ).join(','))
                        .join('\n');

                    const blob = new Blob(['\uFEFF' + csv], {
                        type: 'text/csv;charset=utf-8;'
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'employee-wages.csv';
                    link.click();

                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>

@endsection
