@extends('layouts.app')

@section('content')
    @php
        $shipments = [
            [
                'ref' => 'SHP-2026-0021',
                'order' => 'PO-2026-0040',
                'buyer' => 'Star Fashion Co.',
                'item' => 'Polyester Sewing Thread',
                'quantity' => '200 rolls',
                'amount' => 920000,
                'carrier' => 'ABC Logistics',
                'tracking' => 'ABC-889120',
                'dispatch_date' => '2026-12-03',
                'expected_delivery' => '2026-12-06',
                'status' => 'Ready to Ship',
                'delivery_address' => 'No. 88, Mingalar Industrial Park, Mingaladon Township, Yangon, Myanmar',
                'contact_person' => 'Aung Min',
                'contact_phone' => '09-123456789',
                'notes' => 'Please contact the buyer before dispatch.',
            ],
            [
                'ref' => 'SHP-2026-0020',
                'order' => 'PO-2026-0038',
                'buyer' => 'Royal Garment Factory',
                'item' => 'Cotton Sewing Thread',
                'quantity' => '150 rolls',
                'amount' => 1250000,
                'carrier' => 'Myanmar Express',
                'tracking' => 'MYE-771205',
                'dispatch_date' => '2026-12-02',
                'expected_delivery' => '2026-12-05',
                'status' => 'In Transit',
                'delivery_address' => 'No. 12, Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'contact_person' => 'Mya Mya',
                'contact_phone' => '09-987654321',
                'notes' => 'Buyer requested delivery during business hours.',
            ],
            [
                'ref' => 'SHP-2026-0019',
                'order' => 'PO-2026-0037',
                'buyer' => 'Golden Needle Clothing',
                'item' => 'Plastic Buttons',
                'quantity' => '5,000 pieces',
                'amount' => 760000,
                'carrier' => 'ABC Logistics',
                'tracking' => 'ABC-889001',
                'dispatch_date' => '2026-11-28',
                'expected_delivery' => '2026-12-01',
                'status' => 'Delivered',
                'delivery_address' => 'No. 45, Shwe Lin Ban Industrial Zone, Hlaing Tharyar Township, Yangon, Myanmar',
                'contact_person' => 'Ko Ko',
                'contact_phone' => '09-555555555',
                'notes' => 'Delivery completed successfully.',
            ],
            [
                'ref' => 'SHP-2026-0018',
                'order' => 'PO-2026-0035',
                'buyer' => 'Star Fashion Co.',
                'item' => 'Cotton Fabric',
                'quantity' => '250 yards',
                'amount' => 1800000,
                'carrier' => '',
                'tracking' => '',
                'dispatch_date' => '',
                'expected_delivery' => '2026-12-10',
                'status' => 'Preparing',
                'delivery_address' => 'No. 88, Mingalar Industrial Park, Mingaladon Township, Yangon, Myanmar',
                'contact_person' => 'Aung Min',
                'contact_phone' => '09-123456789',
                'notes' => 'Goods are being prepared for dispatch.',
            ],
        ];
    @endphp

    <div class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6" x-data="{
        shipments: @js($shipments),
    
        search: '',
        statusFilter: 'All Shipment Statuses',
    
        selectedShipment: null,
    
        detailsOpen: false,
        assignmentOpen: false,
    
        toast: '',
        toastVisible: false,
        toastTimer: null,
    
        assignmentForm: {
            carrier: '',
            tracking: '',
            dispatch_date: '',
            expected_delivery: '',
            contact_person: '',
            contact_phone: '',
            delivery_address: '',
            notes: ''
        },
    
        statuses: [
            'Preparing',
            'Ready to Ship',
            'Shipped',
            'In Transit',
            'Out for Delivery',
            'Delivered',
            'Delivery Failed',
            'Returned',
            'Cancelled'
        ],
    
        get filteredShipments() {
            const searchText = this.search.toLowerCase().trim();
    
            return this.shipments.filter(shipment => {
                const matchesSearch = !searchText ||
                    shipment.ref.toLowerCase().includes(searchText) ||
                    shipment.order.toLowerCase().includes(searchText) ||
                    shipment.buyer.toLowerCase().includes(searchText) ||
                    shipment.item.toLowerCase().includes(searchText) ||
                    (shipment.carrier || '').toLowerCase().includes(searchText) ||
                    (shipment.tracking || '').toLowerCase().includes(searchText);
    
                const matchesStatus =
                    this.statusFilter === 'All Shipment Statuses' ||
                    shipment.status === this.statusFilter;
    
                return matchesSearch && matchesStatus;
            });
        },
    
        get totalCount() {
            return this.shipments.length;
        },
    
        get preparingCount() {
            return this.shipments.filter(s => s.status === 'Preparing').length;
        },
    
        get readyCount() {
            return this.shipments.filter(s => s.status === 'Ready to Ship').length;
        },
    
        get transitCount() {
            return this.shipments.filter(s => ['Shipped', 'In Transit', 'Out for Delivery'].includes(s.status)).length;
        },
    
        get deliveredCount() {
            return this.shipments.filter(s => s.status === 'Delivered').length;
        },
    
        get problemCount() {
            return this.shipments.filter(s => ['Delivery Failed', 'Returned', 'Cancelled'].includes(s.status)).length;
        },
    
        formatMoney(amount) {
            return 'MMK ' + Number(amount || 0).toLocaleString('en-US');
        },
    
        formatDate(date) {
            if (!date) return 'Not assigned';
    
            const parsedDate = new Date(date + 'T00:00:00');
    
            if (Number.isNaN(parsedDate.getTime())) {
                return date;
            }
    
            return parsedDate.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        },
    
        statusClass(status) {
            const classes = {
                'Preparing': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Ready to Ship': 'bg-violet-50 text-violet-700 ring-violet-200',
                'Shipped': 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                'In Transit': 'bg-blue-50 text-blue-700 ring-blue-200',
                'Out for Delivery': 'bg-cyan-50 text-cyan-700 ring-cyan-200',
                'Delivered': 'bg-green-50 text-green-700 ring-green-200',
                'Delivery Failed': 'bg-red-50 text-red-700 ring-red-200',
                'Returned': 'bg-orange-50 text-orange-700 ring-orange-200',
                'Cancelled': 'bg-slate-100 text-slate-600 ring-slate-200'
            };
    
            return classes[status] || 'bg-slate-100 text-slate-700 ring-slate-200';
        },
    
        filterByStatus(status) {
            this.statusFilter = status;
        },
    
        resetFilters() {
            this.search = '';
            this.statusFilter = 'All Shipment Statuses';
        },
    
        openDetails(shipment) {
            this.selectedShipment = shipment;
            this.detailsOpen = true;
        },
    
        closeDetails() {
            this.detailsOpen = false;
            this.selectedShipment = null;
        },
    
        openAssignment(shipment) {
            this.selectedShipment = shipment;
    
            this.assignmentForm = {
                carrier: shipment.carrier || '',
                tracking: shipment.tracking || '',
                dispatch_date: shipment.dispatch_date || '',
                expected_delivery: shipment.expected_delivery || '',
                contact_person: shipment.contact_person || '',
                contact_phone: shipment.contact_phone || '',
                delivery_address: shipment.delivery_address || '',
                notes: shipment.notes || ''
            };
    
            this.assignmentOpen = true;
        },
    
        closeAssignment() {
            this.assignmentOpen = false;
            this.selectedShipment = null;
        },
    
        saveAssignment() {
            if (!this.selectedShipment) return;
    
            const shipment = this.shipments.find(
                item => item.ref === this.selectedShipment.ref
            );
    
            if (!shipment) return;
    
            if (!this.assignmentForm.carrier.trim()) {
                this.showToast('Please enter a delivery company.');
                return;
            }
    
            if (!this.assignmentForm.tracking.trim()) {
                this.showToast('Please enter a tracking number.');
                return;
            }
    
            if (!this.assignmentForm.expected_delivery) {
                this.showToast('Please select an expected delivery date.');
                return;
            }
    
            if (!this.assignmentForm.delivery_address.trim()) {
                this.showToast('Please enter the delivery address.');
                return;
            }
    
            if (
                this.assignmentForm.dispatch_date &&
                this.assignmentForm.expected_delivery < this.assignmentForm.dispatch_date
            ) {
                this.showToast('Expected delivery cannot be earlier than dispatch date.');
                return;
            }
    
            shipment.carrier = this.assignmentForm.carrier.trim();
            shipment.tracking = this.assignmentForm.tracking.trim();
            shipment.dispatch_date = this.assignmentForm.dispatch_date;
            shipment.expected_delivery = this.assignmentForm.expected_delivery;
            shipment.contact_person = this.assignmentForm.contact_person.trim();
            shipment.contact_phone = this.assignmentForm.contact_phone.trim();
            shipment.delivery_address = this.assignmentForm.delivery_address.trim();
            shipment.notes = this.assignmentForm.notes.trim();
    
            if (shipment.status === 'Preparing') {
                shipment.status = 'Ready to Ship';
            }
    
            this.assignmentOpen = false;
            this.selectedShipment = null;
    
            this.showToast('Delivery information saved successfully.');
        },
    
        updateShipmentStatus(newStatus) {
            if (!this.selectedShipment) return;
    
            const shipment = this.shipments.find(
                item => item.ref === this.selectedShipment.ref
            );
    
            if (!shipment) return;
    
            if (
                ['Shipped', 'In Transit', 'Out for Delivery'].includes(newStatus) &&
                (!shipment.carrier || !shipment.tracking || !shipment.dispatch_date)
            ) {
                this.showToast('Assign the delivery company, tracking number and dispatch date first.');
                return;
            }
    
            if (newStatus === 'Delivered' && !shipment.carrier) {
                this.showToast('Please assign delivery information before completing this shipment.');
                return;
            }
    
            shipment.status = newStatus;
    
            this.showToast('Shipment status updated to ' + newStatus + '.');
        },
    
        showToast(message) {
            this.toast = message;
            this.toastVisible = true;
    
            if (this.toastTimer) {
                clearTimeout(this.toastTimer);
            }
    
            this.toastTimer = setTimeout(() => {
                this.toastVisible = false;
            }, 3000);
        }
    }" x-cloak>

        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold text-violet-600">Supplier Workspace</p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Shipments &amp; Delivery
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Prepare deliveries, assign carriers and keep buyers informed about shipment progress.
                </p>
            </div>

            <div
                class="flex items-center gap-2 rounded-xl border border-violet-100 bg-violet-50 px-4 py-3 text-sm text-violet-700">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.003 12.003 0 003 9c0 5.591 3.824 10.292 9 11.622C17.176 19.292 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Shipment management</span>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <button type="button" @click="filterByStatus('All Shipment Statuses')"
                class="rounded-2xl border bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                :class="statusFilter === 'All Shipment Statuses' ? 'border-violet-400 ring-2 ring-violet-100' :
                    'border-slate-200'">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Shipments</p>
                    <span class="rounded-xl bg-violet-50 p-2 text-violet-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h13l4 5v5h-2m-11 0H3V7zm5 10a2 2 0 104 0m4 0h-4m-4 0H8m10-5h2" />
                        </svg>
                    </span>
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="totalCount"></p>
                <p class="mt-2 text-xs text-violet-600">View all shipments</p>
            </button>

            <button type="button" @click="filterByStatus('Preparing')"
                class="rounded-2xl border bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                :class="statusFilter === 'Preparing' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200'">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Preparing</p>
                    <span class="rounded-xl bg-amber-50 p-2 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="preparingCount"></p>
                <p class="mt-2 text-xs text-amber-600">Goods being prepared</p>
            </button>

            <button type="button" @click="filterByStatus('In Transit')"
                class="rounded-2xl border bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                :class="statusFilter === 'In Transit' ? 'border-blue-400 ring-2 ring-blue-100' : 'border-slate-200'">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">In Transit</p>
                    <span class="rounded-xl bg-blue-50 p-2 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="transitCount"></p>
                <p class="mt-2 text-xs text-blue-600">Shipped and on the way</p>
            </button>

            <button type="button" @click="filterByStatus('Delivered')"
                class="rounded-2xl border bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                :class="statusFilter === 'Delivered' ? 'border-green-400 ring-2 ring-green-100' : 'border-slate-200'">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Delivered</p>
                    <span class="rounded-xl bg-green-50 p-2 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="deliveredCount"></p>
                <p class="mt-2 text-xs text-green-600">Successfully delivered</p>
            </button>
        </div>

        <!-- Extra Status Counts -->
        <div
            class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-xl border border-slate-200 bg-white px-5 py-4 text-sm">
            <button type="button" @click="filterByStatus('Ready to Ship')"
                class="flex items-center gap-2 text-slate-600 hover:text-violet-700">
                <span class="h-2 w-2 rounded-full bg-violet-500"></span>
                Ready to Ship:
                <span class="font-semibold text-slate-900" x-text="readyCount"></span>
            </button>

            <button type="button" @click="filterByStatus('Delivery Failed')"
                class="flex items-center gap-2 text-slate-600 hover:text-red-700">
                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                Delivery Issues:
                <span class="font-semibold text-slate-900" x-text="problemCount"></span>
            </button>
        </div>

        <!-- Search and Filters -->
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 lg:flex-row">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-5.2-5.2m1.7-5.3a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <input type="search" x-model.debounce.250ms="search"
                        placeholder="Search shipment, order, buyer, carrier or tracking number..."
                        aria-label="Search shipments"
                        class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <select x-model="statusFilter" aria-label="Filter by shipment status"
                        class="min-w-[220px] rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                        <option value="All Shipment Statuses">All Shipment Statuses</option>

                        <template x-for="status in statuses" :key="status">
                            <option :value="status" x-text="status"></option>
                        </template>
                    </select>

                    <button type="button" @click="resetFilters()"
                        class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </button>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <p>
                    Showing
                    <span class="font-semibold text-slate-800" x-text="filteredShipments.length"></span>
                    of
                    <span class="font-semibold text-slate-800" x-text="totalCount"></span>
                    shipments
                </p>

                <p x-show="statusFilter !== 'All Shipment Statuses'">
                    Filter:
                    <span class="font-semibold text-violet-700" x-text="statusFilter"></span>
                </p>
            </div>
        </div>

        <!-- Shipment Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-slate-900">Shipment Records</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Manage delivery information for confirmed purchase orders.
                    </p>
                </div>

                <span class="text-xs font-medium text-slate-500">
                    <span x-text="filteredShipments.length"></span> results
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Shipment</th>
                            <th class="px-5 py-4 font-semibold">Purchase Order</th>
                            <th class="px-5 py-4 font-semibold">Buyer</th>
                            <th class="px-5 py-4 font-semibold">Carrier / Tracking</th>
                            <th class="px-5 py-4 font-semibold">Expected Delivery</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="shipment in filteredShipments" :key="shipment.ref">
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-violet-700" x-text="shipment.ref"></p>
                                    <p class="mt-1 text-xs text-slate-400" x-text="shipment.item"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700"
                                    x-text="shipment.order"></td>

                                <td class="px-5 py-4 font-medium text-slate-700" x-text="shipment.buyer"></td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-700" x-text="shipment.carrier || 'Not assigned'"></p>
                                    <p class="mt-1 text-xs text-slate-400"
                                        x-text="shipment.tracking || 'No tracking number'"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                    x-text="formatDate(shipment.expected_delivery)"></td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="statusClass(shipment.status)" x-text="shipment.status"></span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="openDetails(shipment)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-violet-700 transition hover:bg-violet-50">
                                            View
                                        </button>

                                        <button type="button" @click="openAssignment(shipment)"
                                            x-show="!['Delivered', 'Returned', 'Cancelled'].includes(shipment.status)"
                                            class="rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-violet-700">
                                            Assign Delivery
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredShipments.length === 0">
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div
                                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-5.2-5.2m1.7-5.3a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>

                                <p class="mt-3 font-semibold text-slate-700">No shipments found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Try changing your search or status filter.
                                </p>

                                <button type="button" @click="resetFilters()"
                                    class="mt-3 text-sm font-semibold text-violet-700 hover:text-violet-900">
                                    Clear filters
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- View Shipment Details Modal -->
        <div x-show="detailsOpen" x-transition.opacity @click.self="closeDetails()"
            @keydown.escape.window="if (!assignmentOpen) closeDetails()"
            class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/50 p-4" style="display: none;"
            role="dialog" aria-modal="true" aria-labelledby="shipment-details-title">
            <div x-show="detailsOpen" x-transition
                class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 id="shipment-details-title" class="text-lg font-bold text-slate-900">
                            Shipment Details
                        </h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedShipment?.ref"></p>
                    </div>

                    <button type="button" @click="closeDetails()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Close shipment details">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-6 p-6" x-show="selectedShipment">

                    <!-- Status -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Current shipment status
                            </p>

                            <span class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset"
                                :class="statusClass(selectedShipment?.status)" x-text="selectedShipment?.status"></span>
                        </div>

                        <div class="text-right">
                            <p class="text-xs text-slate-400">Purchase order</p>
                            <p class="mt-1 font-semibold text-violet-700" x-text="selectedShipment?.order"></p>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Order Information</h3>

                        <div class="grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Buyer Business</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedShipment?.buyer"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Shipment Reference</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedShipment?.ref"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Material / Product</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedShipment?.item"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Quantity</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedShipment?.quantity">
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs text-slate-500">Order Amount</p>
                                <p class="mt-1 text-lg font-bold text-slate-900"
                                    x-text="formatMoney(selectedShipment?.amount)"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Carrier Details -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Delivery Assignment</h3>

                        <div class="grid gap-4 rounded-xl border border-slate-200 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Delivery Company / Carrier</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="selectedShipment?.carrier || 'Not assigned'"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Tracking Number</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="selectedShipment?.tracking || 'Not assigned'"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Dispatch Date</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatDate(selectedShipment?.dispatch_date)"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Expected Delivery</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatDate(selectedShipment?.expected_delivery)"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Delivery Address</h3>

                        <div class="rounded-xl border border-violet-100 bg-violet-50/60 p-4">
                            <div class="flex items-start gap-3">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-violet-600 shadow-sm">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">
                                        Ship to
                                    </p>

                                    <p class="mt-2 text-sm font-medium leading-6 text-slate-800"
                                        x-text="selectedShipment?.delivery_address || 'No delivery address provided.'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Contact -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Buyer Delivery Contact</h3>

                        <div class="grid gap-4 rounded-xl border border-slate-200 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Contact Person</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="selectedShipment?.contact_person || 'Not provided'"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Contact Phone</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="selectedShipment?.contact_phone || 'Not provided'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Delivery Notes</h3>

                        <p class="rounded-xl border border-slate-200 p-4 text-sm leading-6 text-slate-600"
                            x-text="selectedShipment?.notes || 'No additional notes.'"></p>
                    </div>

                    <!-- Update Status -->
                    <div x-show="!['Delivered', 'Returned', 'Cancelled'].includes(selectedShipment?.status)"
                        class="rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Update Shipment Status</h3>

                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Update the shipment when you receive confirmation from the delivery company.
                        </p>

                        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                            <select id="shipmentStatusUpdate"
                                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"
                                :value="selectedShipment?.status" @change="updateShipmentStatus($event.target.value)">
                                <template x-for="status in statuses" :key="status">
                                    <option :value="status" x-text="status"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-between">
                    <button type="button" @click="closeDetails()"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Close
                    </button>

                    <button type="button" @click="openAssignment(selectedShipment)"
                        x-show="selectedShipment && !['Delivered', 'Returned', 'Cancelled'].includes(selectedShipment.status)"
                        class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">
                        Edit Delivery Assignment
                    </button>
                </div>
            </div>
        </div>

        <!-- Assign Delivery Modal -->
        <div x-show="assignmentOpen" x-transition.opacity @click.self="closeAssignment()"
            @keydown.escape.window="if (assignmentOpen) closeAssignment()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" style="display: none;"
            role="dialog" aria-modal="true" aria-labelledby="assignment-title">
            <div x-show="assignmentOpen" x-transition
                class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <!-- Form Header -->
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 id="assignment-title" class="text-lg font-bold text-slate-900">
                            Assign Delivery
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            <span x-text="selectedShipment?.ref"></span>
                            <span class="mx-1">·</span>
                            <span x-text="selectedShipment?.order"></span>
                        </p>
                    </div>

                    <button type="button" @click="closeAssignment()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Close assignment form">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Assignment Form -->
                <form @submit.prevent="saveAssignment()" class="space-y-6 p-6">

                    <!-- Carrier Information -->
                    <div>
                        <div class="mb-3">
                            <h3 class="text-sm font-semibold text-slate-900">Delivery Company Information</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Enter the carrier responsible for transporting this shipment.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="deliveryCarrier" class="mb-2 block text-sm font-medium text-slate-700">
                                    Delivery Company / Carrier <span class="text-red-500">*</span>
                                </label>

                                <input id="deliveryCarrier" type="text" x-model="assignmentForm.carrier"
                                    maxlength="150" required placeholder="e.g. ABC Logistics"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>

                            <div>
                                <label for="trackingNumber" class="mb-2 block text-sm font-medium text-slate-700">
                                    Tracking Number <span class="text-red-500">*</span>
                                </label>

                                <input id="trackingNumber" type="text" x-model="assignmentForm.tracking"
                                    maxlength="100" required placeholder="e.g. ABC-889120"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Schedule -->
                    <div>
                        <div class="mb-3">
                            <h3 class="text-sm font-semibold text-slate-900">Delivery Schedule</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Set the dispatch date and expected arrival date.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="dispatchDate" class="mb-2 block text-sm font-medium text-slate-700">
                                    Dispatch Date
                                </label>

                                <input id="dispatchDate" type="date" x-model="assignmentForm.dispatch_date"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">

                                <p class="mt-1 text-xs text-slate-400">
                                    Leave blank until goods are dispatched.
                                </p>
                            </div>

                            <div>
                                <label for="expectedDelivery" class="mb-2 block text-sm font-medium text-slate-700">
                                    Expected Delivery Date <span class="text-red-500">*</span>
                                </label>

                                <input id="expectedDelivery" type="date" x-model="assignmentForm.expected_delivery"
                                    required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div>
                        <div class="mb-3">
                            <h3 class="text-sm font-semibold text-slate-900">Buyer Delivery Address</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Confirm the buyer's delivery destination before assigning the carrier.
                            </p>
                        </div>

                        <label for="deliveryAddress" class="mb-2 block text-sm font-medium text-slate-700">
                            Full Delivery Address <span class="text-red-500">*</span>
                        </label>

                        <textarea id="deliveryAddress" x-model="assignmentForm.delivery_address" rows="3" maxlength="1000" required
                            placeholder="Enter the complete delivery address..."
                            class="w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Buyer Delivery Contact</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contactPerson" class="mb-2 block text-sm font-medium text-slate-700">
                                    Contact Person
                                </label>

                                <input id="contactPerson" type="text" x-model="assignmentForm.contact_person"
                                    maxlength="150" placeholder="Buyer contact name"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>

                            <div>
                                <label for="contactPhone" class="mb-2 block text-sm font-medium text-slate-700">
                                    Contact Phone
                                </label>

                                <input id="contactPhone" type="tel" x-model="assignmentForm.contact_phone"
                                    maxlength="30" placeholder="09-xxxxxxxxx"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="deliveryNotes" class="mb-2 block text-sm font-medium text-slate-700">
                            Delivery Instructions / Notes
                        </label>

                        <textarea id="deliveryNotes" x-model="assignmentForm.notes" rows="3" maxlength="1000"
                            placeholder="Special handling instructions or delivery notes..."
                            class="w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </div>

                    <!-- Information -->
                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                        <div class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>

                            <div class="text-sm text-blue-900">
                                <p class="font-semibold">Before saving</p>
                                <p class="mt-1 leading-5">
                                    Check the carrier, tracking number and buyer address carefully.
                                    Saving the assignment changes a Preparing shipment to Ready to Ship.
                                    It does not mean the goods have already been dispatched.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="closeAssignment()"
                            class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>

                        <button type="submit"
                            class="rounded-xl bg-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-700">
                            Save Delivery Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toast -->
        <div x-show="toastVisible" x-transition
            class="fixed bottom-5 right-5 z-[60] max-w-sm rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
            style="display: none;" role="status" aria-live="polite" x-text="toast"></div>

    </div>
@endsection
