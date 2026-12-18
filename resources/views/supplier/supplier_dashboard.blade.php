@php
    $moduleLink = fn (string $module) => route('role.module', [
        'roleSlug' => request()->route('roleSlug', 'supplier'),
        'module' => $module,
    ]);
    $dashboard = $supplierDashboard ?? [];
    $activity = $dashboard['requestActivity'] ?? [];
    $recentShipmentDeliveries = $dashboard['recentShipmentDeliveries'] ?? collect();
    $recentRequests = $dashboard['recentRequests'] ?? collect();
    $recentOrders = $dashboard['recentOrders'] ?? collect();
    $maxActivity = max(1, collect($activity)->max(fn ($day) => max($day['received'], $day['responded'])) ?? 0);
    $chartMax = max(4, (int) (ceil($maxActivity / 4) * 4));
    $chartLeft = 44;
    $chartTop = 18;
    $chartPlotWidth = 840;
    $chartPlotHeight = 218;
    $chartSlotWidth = $chartPlotWidth / max(1, count($activity));
    $chartBarWidth = min(14, $chartSlotWidth * 0.48);
    $responsePoints = collect($activity)->values()->map(function ($day, $index) use ($chartLeft, $chartTop, $chartPlotHeight, $chartSlotWidth, $chartMax) {
        $x = $chartLeft + ($index * $chartSlotWidth) + ($chartSlotWidth / 2);
        $y = $chartTop + $chartPlotHeight - (($day['responded'] / $chartMax) * $chartPlotHeight);
        return round($x, 1) . ',' . round($y, 1);
    })->implode(' ');
@endphp

<div class="min-h-[calc(100vh-4.5rem)] w-full space-y-6 bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
    <section aria-label="Supplier overview" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $summaryCards = [
                ['label' => __('Material Listings'), 'value' => $dashboard['listingCount'] ?? 0, 'note' => __('Your listed materials'), 'icon' => 'layers', 'href' => $moduleLink('supplier-material-listings')],
                ['label' => __('Open Requests'), 'value' => $dashboard['openRequestCount'] ?? 0, 'note' => __('Waiting for your reply'), 'icon' => 'mail', 'href' => $moduleLink('supplier-material-requests')],
                ['label' => __('Responses Sent'), 'value' => $dashboard['respondedRequestCount'] ?? 0, 'note' => __('Requests you answered'), 'icon' => 'check-circle', 'href' => $moduleLink('supplier-material-requests')],
                ['label' => __('Purchase Orders'), 'value' => $dashboard['orderCount'] ?? 0, 'note' => __('Orders received'), 'icon' => 'activity', 'href' => $moduleLink('purchase-orders')],
            ];
        @endphp
        @foreach ($summaryCards as $card)
            <a href="{{ $card['href'] }}" class="group rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-[#005BFF]/40 hover:shadow-md sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-3xl font-medium tracking-tight text-slate-900">{{ number_format((int) $card['value']) }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $card['note'] }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#EAF2FF] text-[#005BFF] group-hover:bg-[#DCEAFF]">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                </div>
            </a>
        @endforeach
    </section>

    <section class="grid gap-4 xl:grid-cols-3">
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ __('Request activity') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Requests received and responses sent over the last 30 days.') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-2 text-xs text-slate-500"><span class="h-2.5 w-2.5 rounded-sm bg-[#d1d5db]"></span>{{ __('Received') }}</span>
                    <span class="inline-flex items-center gap-2 text-xs text-slate-500"><span class="h-0.5 w-4 bg-[#005BFF]"></span>{{ __('Responses') }}</span>
                    <span class="rounded-md bg-[#f1f2f4] px-2.5 py-1 text-xs font-medium text-slate-600">{{ __('Last 30 days') }}</span>
                </div>
            </div>

            <svg class="mt-5 h-64 w-full overflow-visible" viewBox="0 0 900 290" preserveAspectRatio="none" role="img" aria-label="{{ __('Incoming requests and supplier responses over the last 30 days') }}">
                <title>{{ __('Request activity over the last 30 days') }}</title>
                <desc>{{ __('Light bars show requests received. The dark line shows responses sent.') }}</desc>
                @for ($tick = 0; $tick <= 4; $tick++)
                    @php
                        $tickY = $chartTop + $chartPlotHeight - (($tick / 4) * $chartPlotHeight);
                        $tickValue = (int) round(($tick / 4) * $chartMax);
                    @endphp
                    <line x1="{{ $chartLeft }}" y1="{{ $tickY }}" x2="890" y2="{{ $tickY }}" stroke="#e8ebef" stroke-width="1" />
                    <text x="34" y="{{ $tickY + 4 }}" text-anchor="end" fill="#000000" font-size="12" font-weight="500">{{ $tickValue }}</text>
                @endfor

                @foreach ($activity as $index => $day)
                    @php
                        $barHeight = max(3, ($day['received'] / $chartMax) * $chartPlotHeight);
                        $barX = $chartLeft + ($index * $chartSlotWidth) + (($chartSlotWidth - $chartBarWidth) / 2);
                        $barY = $chartTop + $chartPlotHeight - $barHeight;
                        $centerX = $chartLeft + ($index * $chartSlotWidth) + ($chartSlotWidth / 2);
                    @endphp
                    <rect x="{{ round($barX, 1) }}" y="{{ round($barY, 1) }}" width="{{ round($chartBarWidth, 1) }}" height="{{ round($barHeight, 1) }}" rx="3" fill="#d1d5db">
                        <title>{{ $day['label'] }}: {{ $day['received'] }} {{ __('requests received') }}</title>
                    </rect>
                    @if (in_array($index, [0, 5, 10, 15, 20, 25, 29], true))
                        <text x="{{ round($centerX, 1) }}" y="270" text-anchor="middle" fill="#64748b" font-size="12">{{ $day['label'] }}</text>
                    @endif
                @endforeach

                <polyline points="{{ $responsePoints }}" fill="none" stroke="#005BFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                @foreach ($activity as $index => $day)
                    @php
                        $pointX = $chartLeft + ($index * $chartSlotWidth) + ($chartSlotWidth / 2);
                        $pointY = $chartTop + $chartPlotHeight - (($day['responded'] / $chartMax) * $chartPlotHeight);
                    @endphp
                    @if ($day['responded'] > 0)
                        <circle cx="{{ round($pointX, 1) }}" cy="{{ round($pointY, 1) }}" r="4" fill="#005BFF" stroke="#ffffff" stroke-width="2">
                            <title>{{ $day['label'] }}: {{ $day['responded'] }} {{ __('responses sent') }}</title>
                        </circle>
                    @endif
                @endforeach
            </svg>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ __('Recent shipment & delivery') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Your latest shipment and delivery updates.') }}</p>
                </div>
                <a href="{{ route('role.shipments-delivery.index', ['roleSlug' => request()->route('roleSlug', 'supplier')]) }}" class="shrink-0 text-sm font-semibold text-[#005BFF] hover:text-[#004FE0]">{{ __('View all') }}</a>
            </div>
            @if ($recentShipmentDeliveries->isNotEmpty())
                <div class="mt-4 divide-y divide-slate-100">
                    @foreach ($recentShipmentDeliveries as $shipment)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $shipment->reference }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $shipment->business_name ?: __('Business unavailable') }} · {{ \Illuminate\Support\Carbon::parse($shipment->activity_date)->format('M j, Y') }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-[#f1f2f4] px-2.5 py-1 text-xs font-medium text-slate-600">{{ $shipment->status_label }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-4 flex h-36 items-center justify-center px-4 text-center text-sm text-slate-500">
                    {{ __('No shipment or delivery updates yet.') }}
                </div>
            @endif
        </article>
    </section>

    <section class="grid gap-4 xl:grid-cols-2">
        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ __('Recent material requests') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Latest requests sent to your business.') }}</p>
                </div>
                <a href="{{ $moduleLink('supplier-material-requests') }}" class="text-sm font-semibold text-[#005BFF] hover:text-[#004FE0]">{{ __('View all') }}</a>
            </div>
            @if ($recentRequests->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach ($recentRequests as $request)
                        @php $requestStatus = $request->status_label ?: $request->status_value; @endphp
                        <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $request->rfq_number }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $request->business_name ?: __('Business unavailable') }} · {{ \Illuminate\Support\Carbon::parse($request->request_date)->format('M j, Y') }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-[#f1f2f4] px-2.5 py-1 text-xs font-medium text-slate-600">{{ $requestStatus }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="px-5 py-8 text-center text-sm text-slate-500">{{ __('No material requests yet.') }}</p>
            @endif
        </article>

        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ __('Recent purchase orders') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Latest orders from your buyers.') }}</p>
                </div>
                <a href="{{ $moduleLink('purchase-orders') }}" class="text-sm font-semibold text-[#005BFF] hover:text-[#004FE0]">{{ __('View all') }}</a>
            </div>
            @if ($recentOrders->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach ($recentOrders as $order)
                        @php $orderStatus = $order->status_label ?: $order->status_value; @endphp
                        <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $order->po_number }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $order->business_name }} · {{ \Illuminate\Support\Carbon::parse($order->order_date)->format('M j, Y') }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="rounded-full bg-[#f1f2f4] px-2.5 py-1 text-xs font-medium text-slate-600">{{ $orderStatus }}</span>
                                <p class="mt-1 text-xs text-slate-500">{{ number_format((float) $order->total_amount, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="px-5 py-8 text-center text-sm text-slate-500">{{ __('No purchase orders yet.') }}</p>
            @endif
        </article>
    </section>
</div>
