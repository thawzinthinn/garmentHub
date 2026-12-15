@extends('layouts.app')

@section('title', 'Shipments & Delivery')

@section('content')
    <div x-data="supplierShipmentsPage()" class="min-h-screen space-y-6 bg-slate-50/70 p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-violet-700">Supplier Workspace</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Shipments &amp; Delivery</h1>
                <p class="mt-1 text-sm text-slate-500">Move paid or partially paid material requests into fulfillment and keep a transfer record.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Paid Material Requests</p>
                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="shipments.length"></p>
                <p class="mt-1 text-xs text-slate-400">Accepted payments, ready for fulfillment</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-amber-700">Ready to Transfer</p>
                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="readyCount"></p>
                <p class="mt-1 text-xs text-slate-400">Waiting for your transfer confirmation</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-emerald-700">Transferred</p>
                <p class="mt-3 text-3xl font-bold text-slate-900" x-text="transferredCount"></p>
                <p class="mt-1 text-xs text-slate-400">Marked as sent to the buyer</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">Paid Material Requests</h2>
                    <p class="mt-1 text-sm text-slate-500">Only requests with supplier-accepted payment are shown.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label>
                        <span class="sr-only">Search paid requests</span>
                        <input type="search" x-model.debounce.200ms="search" placeholder="Search RFQ, buyer or material..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100 sm:w-72">
                    </label>
                    <select x-model="statusFilter" aria-label="Filter by transfer status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-600 outline-none focus:border-violet-500">
                        <option value="all">All Transfer Statuses</option>
                        <option value="ready_to_transfer">Ready to Transfer</option>
                        <option value="transferred">Transferred</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">RFQ / Quotation</th>
                            <th class="px-5 py-4 font-semibold">Buyer</th>
                            <th class="px-5 py-4 font-semibold">Materials</th>
                            <th class="px-5 py-4 font-semibold">Accepted Amount</th>
                            <th class="px-5 py-4 font-semibold">Delivery</th>
                            <th class="px-5 py-4 font-semibold">Transfer Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="shipment in filteredShipments" :key="shipment.id">
                            <tr class="align-top transition hover:bg-slate-50/80">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-violet-700" x-text="shipment.rfq_ref"></p>
                                    <p class="mt-1 text-xs text-slate-500" x-text="shipment.quotation_ref"></p>
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-700" x-text="shipment.buyer"></td>
                                <td class="px-5 py-4">
                                    <div class="space-y-2">
                                        <template x-for="(item, itemIndex) in shipment.items" :key="itemIndex">
                                            <div :class="itemIndex ? 'border-t border-slate-100 pt-2' : ''">
                                                <p class="font-medium text-slate-800" x-text="item.name"></p>
                                                <p class="mt-0.5 text-xs text-slate-500" x-text="`${Number(item.quantity).toLocaleString()} ${item.unit}`"></p>
                                                <div x-show="item.colors?.length" class="mt-1 flex flex-wrap gap-1.5">
                                                    <template x-for="color in item.colors" :key="color.name">
                                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600">
                                                            <span class="h-2.5 w-2.5 rounded-full border border-slate-300" :style="`background-color: ${color.code || '#e2e8f0'}`"></span>
                                                            <span x-text="color.name"></span>
                                                        </span>
                                                    </template>
                                                </div>
                                                <p class="mt-1 text-xs font-medium text-slate-600" x-text="`Amount: ${formatMoney(item.total)}`"></p>
                                            </div>
                                        </template>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-slate-800" x-text="formatMoney(shipment.accepted_amount)"></p>
                                    <p class="mt-1 text-xs text-slate-500" x-text="`Total: ${formatMoney(shipment.total_amount)}`"></p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-slate-700" x-text="formatDate(shipment.delivery_date)"></p>
                                    <p class="mt-1 max-w-[220px] text-xs leading-5 text-slate-500" x-text="shipment.delivery_address || 'Address not provided'"></p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold" :class="shipment.transfer_status === 'transferred' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="shipment.transfer_status === 'transferred' ? 'Transferred' : 'Ready to Transfer'"></span>
                                    <p x-show="shipment.transferred_at" class="mt-1 text-xs text-slate-500" x-text="formatDateTime(shipment.transferred_at)"></p>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex flex-col items-end gap-2">
                                        <a :href="detailUrlTemplate.replace('__ID__', shipment.id)" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700">View details</a>
                                        <button type="button" x-show="shipment.transfer_status !== 'transferred'" @click="openTransfer(shipment)" class="inline-flex items-center gap-2 rounded-lg bg-violet-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-violet-800">
                                            <x-icon name="truck" class="h-4 w-4" /> Mark Transferred
                                        </button>
                                        <span x-show="shipment.transfer_status === 'transferred'" class="text-xs font-medium text-emerald-700">Transfer recorded</span>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredShipments.length === 0">
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400"><x-icon name="package-check" class="h-6 w-6" /></div>
                                <p class="mt-3 font-semibold text-slate-800">No paid material requests found</p>
                                <p class="mt-1 text-sm text-slate-500">Requests appear here after you accept the buyer’s payment.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500"><span x-text="`Showing ${filteredShipments.length} of ${shipments.length} paid material requests`"></span></div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-violet-200 bg-white shadow-sm">
            <div class="border-b border-violet-100 bg-violet-50/60 px-5 py-4">
                <h2 class="font-bold text-slate-900">Damage replacement shipments</h2>
                <p class="mt-1 text-sm text-slate-600">Replacement deliveries requested by business owners. Mark each shipment transferred when it leaves your facility.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($replacementDeliveries as $delivery)
                    <article class="space-y-3 p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-semibold text-slate-900">{{ $delivery['reference'] }}</h3>
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $delivery['status'] === 'received' ? 'bg-emerald-50 text-emerald-700' : ($delivery['status'] === 'transferred' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">{{ $delivery['status'] === 'ready_to_transfer' ? 'Ready to transfer' : ($delivery['status'] === 'transferred' ? 'Transferred' : 'Received by business') }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-600">{{ $delivery['rfq_number'] }} · {{ $delivery['business_name'] }}</p>
                                <p class="mt-1 text-xs text-slate-500">Created {{ \Illuminate\Support\Carbon::parse($delivery['created_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') }}{{ $delivery['transferred_at'] ? ' · Transferred ' . \Illuminate\Support\Carbon::parse($delivery['transferred_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '' }}{{ $delivery['received_at'] ? ' · Received ' . \Illuminate\Support\Carbon::parse($delivery['received_at'], 'UTC')->timezone('Asia/Yangon')->format('M j, Y g:i A') : '' }}</p>
                            </div>
                            @if ($delivery['status'] === 'ready_to_transfer')
                                <form method="POST" action="{{ route('role.damage-reports.deliveries.transfer', ['roleSlug' => $roleSlug, 'delivery' => $delivery['id']]) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2.5 text-xs font-semibold text-white hover:bg-violet-800">Mark transferred</button>
                                </form>
                            @endif
                        </div>
                        @if ($delivery['owner_note'])
                            <p class="rounded-lg bg-violet-50 px-3 py-2 text-sm text-violet-900"><span class="font-semibold">Business owner note:</span> {{ $delivery['owner_note'] }}</p>
                        @endif
                        @if ($delivery['supplier_note'])
                            <p class="text-sm text-slate-600"><span class="font-semibold">Delivery note:</span> {{ $delivery['supplier_note'] }}</p>
                        @endif
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($delivery['items'] as $item)
                                <div class="rounded-lg bg-slate-50 px-3 py-2 text-sm">
                                    <p class="font-semibold text-slate-800">{{ $item['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Sent {{ number_format($item['sent_quantity'], 3) }} {{ $item['unit'] }} · Accepted {{ number_format($item['accepted_quantity'], 3) }} · Rejected {{ number_format($item['rejected_quantity'], 3) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-500">Replacement shipments will appear here after you create them from a damage report.</p>
                @endforelse
            </div>
        </section>

        <div x-show="transferOpen" x-cloak x-transition.opacity @click.self="closeTransfer()" @keydown.escape.window="closeTransfer()" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4" style="display:none" role="dialog" aria-modal="true" aria-labelledby="transfer-modal-title">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 id="transfer-modal-title" class="text-lg font-bold text-slate-900">Confirm material transfer</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedShipment?.rfq_ref"></p>
                    </div>
                    <button type="button" @click="closeTransfer()" aria-label="Close" class="rounded-lg px-2 py-1 text-xl text-slate-400 hover:bg-slate-100">&times;</button>
                </div>
                <form method="POST" :action="transferUrlTemplate.replace('__ID__', selectedShipment?.id || '')" class="space-y-4 p-6">
                    @csrf
                    <p class="text-sm leading-6 text-slate-600">Confirm that this paid or partially paid request is being transferred for fulfillment. This records the transfer against the supplier quotation.</p>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Buyer</p>
                        <p class="mt-1 font-semibold text-slate-800" x-text="selectedShipment?.buyer"></p>
                        <p class="mt-3 text-xs font-medium text-slate-500">Accepted payment</p>
                        <p class="mt-1 font-semibold text-emerald-700" x-text="formatMoney(selectedShipment?.accepted_amount)"></p>
                    </div>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-slate-700">Transfer note <span class="font-normal text-slate-400">(optional)</span></span>
                        <textarea name="transfer_note" x-model="transferNote" rows="3" maxlength="1000" placeholder="Add a dispatch or handoff note..." class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </label>
                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                        <button type="button" @click="closeTransfer()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">Confirm Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function supplierShipmentsPage() {
            return {
                shipments: @js($shipments ?? []),
                search: '',
                statusFilter: 'all',
                selectedShipment: null,
                transferOpen: false,
                transferNote: '',
                transferUrlTemplate: @js(route('role.shipments-delivery.transfer', ['roleSlug' => $roleSlug, 'quotation' => '__ID__'])),
                detailUrlTemplate: @js(route('role.shipments-delivery.show', ['roleSlug' => $roleSlug, 'quotation' => '__ID__'])),
                get filteredShipments() {
                    const query = this.search.trim().toLowerCase();
                    return this.shipments.filter((shipment) => {
                        const itemMatches = shipment.items.some((item) => (item.name || '').toLowerCase().includes(query));
                        const matchesSearch = !query || shipment.rfq_ref.toLowerCase().includes(query)
                            || shipment.quotation_ref.toLowerCase().includes(query)
                            || shipment.buyer.toLowerCase().includes(query) || itemMatches;
                        const matchesStatus = this.statusFilter === 'all' || shipment.transfer_status === this.statusFilter;
                        return matchesSearch && matchesStatus;
                    });
                },
                get readyCount() {
                    return this.shipments.filter((shipment) => shipment.transfer_status !== 'transferred').length;
                },
                get transferredCount() {
                    return this.shipments.filter((shipment) => shipment.transfer_status === 'transferred').length;
                },
                openTransfer(shipment) {
                    this.selectedShipment = shipment;
                    this.transferNote = shipment.transfer_note || '';
                    this.transferOpen = true;
                },
                closeTransfer() {
                    this.transferOpen = false;
                    this.selectedShipment = null;
                    this.transferNote = '';
                },
                formatMoney(amount) {
                    return 'MMK ' + Number(amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                formatDate(value) {
                    if (!value) return '—';
                    const date = new Date(value + 'T00:00:00');
                    return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                },
                formatDateTime(value) {
                    if (!value) return '';
                    const date = new Date(value);
                    return Number.isNaN(date.getTime()) ? value : date.toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
                }
            };
        }
    </script>
@endsection
