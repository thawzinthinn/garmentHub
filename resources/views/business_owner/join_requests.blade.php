@extends('layouts.app')

@section('title', 'Join Requests')

@section('content')
    <div x-data="joinRequestsPage()" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Join Requests</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Review and manage employees requesting to join your business.
                </p>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Requests</p>
                <p class="mt-2 text-2xl font-bold text-slate-800" x-text="requests.length"></p>
                <p class="mt-1 text-xs text-slate-400">All join requests</p>
            </div>

            <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-amber-600">Pending Requests</p>
                <p class="mt-2 text-2xl font-bold text-slate-800" x-text="countByStatus('pending')"></p>
                <p class="mt-1 text-xs text-slate-400">Waiting for your review</p>
            </div>

            <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-emerald-600">Approved Requests</p>
                <p class="mt-2 text-2xl font-bold text-slate-800" x-text="countByStatus('approved')"></p>
                <p class="mt-1 text-xs text-slate-400">Accepted employees</p>
            </div>

            <div class="rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-rose-600">Rejected Requests</p>
                <p class="mt-2 text-2xl font-bold text-slate-800" x-text="countByStatus('rejected')"></p>
                <p class="mt-1 text-xs text-slate-400">Declined requests</p>
            </div>
        </div>

        {{-- Requests Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Search and Filter --}}
            <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-800">Employee Requests</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Review employee access requests.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="Search employee..."
                            class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100 sm:w-64">
                        <svg class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </div>

                    <select x-model="statusFilter"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Employee</th>
                            <th class="px-5 py-4 font-semibold">Requested Role</th>
                            <th class="px-5 py-4 font-semibold">Request Date</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="request in filteredRequests()" :key="request.id">
                            <tr class="transition hover:bg-slate-50">
                                {{-- Employee --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-700"
                                            x-text="initials(request.name)">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800" x-text="request.name"></p>
                                            <p class="mt-1 text-xs text-slate-500" x-text="request.email"></p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Role --}}
                                <td class="px-5 py-4">
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700"
                                        x-text="request.role">
                                    </span>
                                </td>

                                {{-- Date --}}
                                <td class="px-5 py-4 text-slate-600" x-text="formatDate(request.requestDate)">
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-amber-100 text-amber-700': request.status === 'pending',
                                            'bg-emerald-100 text-emerald-700': request.status === 'approved',
                                            'bg-rose-100 text-rose-700': request.status === 'rejected'
                                        }"
                                        x-text="capitalize(request.status)"></span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="viewRequest(request)"
                                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                                            View
                                        </button>

                                        <template x-if="request.status === 'pending'">
                                            <div class="flex gap-2">
                                                <button type="button" @click="confirmAction(request, 'approved')"
                                                    class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                                    Approve
                                                </button>

                                                <button type="button" @click="confirmAction(request, 'rejected')"
                                                    class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">
                                                    Reject
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        {{-- Empty State --}}
                        <tr x-show="filteredRequests().length === 0">
                            <td colspan="5" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm4 13v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75">
                                        </path>
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-slate-700">No join requests found</p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your search or status filter.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">
                Showing <span x-text="filteredRequests().length"></span>
                of <span x-text="requests.length"></span> requests
            </div>
        </div>

        {{-- View Details Modal --}}
        <div x-show="showDetailsModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @keydown.escape.window="showDetailsModal = false">
            <div @click.outside="showDetailsModal = false" class="w-full max-w-lg rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-bold text-slate-800">Request Details</h3>
                    <button @click="showDetailsModal = false"
                        class="text-2xl text-slate-400 hover:text-slate-700">&times;</button>
                </div>

                <template x-if="selectedRequest">
                    <div class="space-y-4 p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-purple-100 text-lg font-bold text-purple-700"
                                x-text="initials(selectedRequest.name)"></div>
                            <div>
                                <h4 class="font-semibold text-slate-800" x-text="selectedRequest.name"></h4>
                                <p class="text-sm text-slate-500" x-text="selectedRequest.email"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-lg bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Requested Role</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedRequest.role"></p>
                            </div>
                            <div class="rounded-lg bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Request Date</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800"
                                    x-text="formatDate(selectedRequest.requestDate)"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Message</p>
                            <p class="mt-1 rounded-lg bg-slate-50 p-3 text-sm text-slate-700"
                                x-text="selectedRequest.message || 'No additional message provided.'"></p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-500">Request Status</p>
                            <p class="mt-1 text-sm font-semibold"
                                :class="{
                                    'text-amber-600': selectedRequest.status === 'pending',
                                    'text-emerald-600': selectedRequest.status === 'approved',
                                    'text-rose-600': selectedRequest.status === 'rejected'
                                }"
                                x-text="capitalize(selectedRequest.status)"></p>
                        </div>

                        <template x-if="selectedRequest.status === 'pending'">
                            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                                <button @click="confirmAction(selectedRequest, 'rejected')"
                                    class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                    Reject
                                </button>
                                <button @click="confirmAction(selectedRequest, 'approved')"
                                    class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-800">
                                    Approve Request
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        {{-- Confirmation Modal --}}
        <div x-show="showConfirmModal" x-cloak
            class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 p-4"
            @keydown.escape.window="showConfirmModal = false">
            <div @click.outside="showConfirmModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-800"
                    x-text="pendingAction === 'approved' ? 'Approve Join Request?' : 'Reject Join Request?'"></h3>

                <p class="mt-2 text-sm text-slate-500">
                    <span x-text="pendingRequest?.name"></span>
                    <span
                        x-text="pendingAction === 'approved'
                    ? ' will be accepted into your business.'
                    : ' will not be accepted into your business.'"></span>
                </p>

                <div class="mt-6 flex justify-end gap-3">
                    <button @click="showConfirmModal = false"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>

                    <button @click="applyAction()" class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
                        :class="pendingAction === 'approved'
                            ?
                            'bg-emerald-600 hover:bg-emerald-700' :
                            'bg-rose-600 hover:bg-rose-700'"
                        x-text="pendingAction === 'approved' ? 'Yes, Approve' : 'Yes, Reject'"></button>
                </div>
            </div>
        </div>

        {{-- Toast --}}
        <div x-show="toast.show" x-cloak x-transition
            class="fixed bottom-5 right-5 z-[70] rounded-lg px-5 py-3 text-sm font-medium text-white shadow-lg"
            :class="toast.type === 'success' ? 'bg-emerald-600' : 'bg-rose-600'" x-text="toast.message"></div>
    </div>

    <script>
        function joinRequestsPage() {
            return {
                search: '',
                statusFilter: 'all',

                showDetailsModal: false,
                showConfirmModal: false,

                selectedRequest: null,
                pendingRequest: null,
                pendingAction: '',

                toast: {
                    show: false,
                    message: '',
                    type: 'success',
                },

                // Demonstration data only.
                // Replace with records from Laravel when backend integration is ready.
                requests: [{
                        id: 1,
                        name: 'Aung Aung',
                        email: 'aung@example.com',
                        role: 'Production Manager',
                        requestDate: '2026-12-05',
                        status: 'pending',
                        message: 'I would like to join your business as a Production Manager.',
                    },
                    {
                        id: 2,
                        name: 'Su Su',
                        email: 'susu@example.com',
                        role: 'Production Manager',
                        requestDate: '2026-12-04',
                        status: 'pending',
                        message: 'I have experience in production planning and monitoring.',
                    },
                    {
                        id: 3,
                        name: 'Kyaw Kyaw',
                        email: 'kyaw@example.com',
                        role: 'Production Manager',
                        requestDate: '2026-12-02',
                        status: 'approved',
                        message: 'I am interested in joining your team.',
                    },
                    {
                        id: 4,
                        name: 'Mya Mya',
                        email: 'mya@example.com',
                        role: 'Production Manager',
                        requestDate: '2026-12-01',
                        status: 'rejected',
                        message: 'I would like to request employee access.',
                    },
                ],

                filteredRequests() {
                    return this.requests.filter(request => {
                        const keyword = this.search.toLowerCase();

                        const matchesSearch =
                            request.name.toLowerCase().includes(keyword) ||
                            request.email.toLowerCase().includes(keyword);

                        const matchesStatus =
                            this.statusFilter === 'all' ||
                            request.status === this.statusFilter;

                        return matchesSearch && matchesStatus;
                    });
                },

                countByStatus(status) {
                    return this.requests.filter(request => request.status === status).length;
                },

                initials(name) {
                    return name
                        .split(' ')
                        .map(part => part.charAt(0))
                        .slice(0, 2)
                        .join('')
                        .toUpperCase();
                },

                capitalize(value) {
                    return value.charAt(0).toUpperCase() + value.slice(1);
                },

                formatDate(date) {
                    return new Date(date + 'T00:00:00').toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    });
                },

                viewRequest(request) {
                    this.selectedRequest = request;
                    this.showDetailsModal = true;
                },

                confirmAction(request, action) {
                    this.pendingRequest = request;
                    this.pendingAction = action;
                    this.showDetailsModal = false;
                    this.showConfirmModal = true;
                },

                applyAction() {
                    if (!this.pendingRequest) return;

                    this.pendingRequest.status = this.pendingAction;

                    this.showConfirmModal = false;
                    this.pendingRequest = null;

                    this.showToast(
                        this.pendingAction === 'approved' ?
                        'Join request approved successfully.' :
                        'Join request rejected successfully.',
                        'success'
                    );
                },

                showToast(message, type = 'success') {
                    this.toast.message = message;
                    this.toast.type = type;
                    this.toast.show = true;

                    setTimeout(() => {
                        this.toast.show = false;
                    }, 3000);
                },
            };
        }
    </script>
@endsection
