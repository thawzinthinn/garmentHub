<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class SupplierDashboardData
{
    public function forUser(int $userId): array
    {
        $supplierProfileId = DB::table('supplier_profiles')
            ->where('user_id', $userId)
            ->value('id');

        $days = collect(range(29, 0))->map(function (int $offset): array {
            $day = CarbonImmutable::today()->subDays($offset);

            return [
                'key' => $day->format('Y-m-d'),
                'label' => $day->format('M j'),
                'received' => 0,
                'responded' => 0,
            ];
        });

        if (! $supplierProfileId) {
            return [
                'listingCount' => 0,
                'openRequestCount' => 0,
                'respondedRequestCount' => 0,
                'orderCount' => 0,
                'requestActivity' => $days->all(),
                'recentShipmentDeliveries' => collect(),
                'recentRequests' => collect(),
                'recentOrders' => collect(),
            ];
        }

        $requestQuery = DB::table('rfq_recipients as recipients')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->where('recipients.supplier_profile_id', $supplierProfileId);

        $activityStart = $days->first()['key'] . ' 00:00:00';
        $activityEnd = CarbonImmutable::today()->addDay()->format('Y-m-d') . ' 00:00:00';
        $receivedCounts = (clone $requestQuery)
            ->where('rfqs.request_date', '>=', $activityStart)
            ->where('rfqs.request_date', '<', $activityEnd)
            ->selectRaw('DATE(rfqs.request_date) as day_key, COUNT(*) as total')
            ->groupByRaw('DATE(rfqs.request_date)')
            ->pluck('total', 'day_key');
        $responseCounts = (clone $requestQuery)
            ->whereNotNull('recipients.responded_at')
            ->where('recipients.responded_at', '>=', $activityStart)
            ->where('recipients.responded_at', '<', $activityEnd)
            ->selectRaw('DATE(recipients.responded_at) as day_key, COUNT(*) as total')
            ->groupByRaw('DATE(recipients.responded_at)')
            ->pluck('total', 'day_key');

        $requestActivity = $days->map(function (array $day) use ($receivedCounts, $responseCounts): array {
            $day['received'] = (int) ($receivedCounts[$day['key']] ?? 0);
            $day['responded'] = (int) ($responseCounts[$day['key']] ?? 0);

            return $day;
        })->all();

        $recentRequests = (clone $requestQuery)
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->join('master_data_items as response_status', 'response_status.id', '=', 'recipients.response_status_id')
            ->orderByDesc('rfqs.request_date')
            ->limit(3)
            ->get([
                'rfqs.rfq_number',
                'businesses.business_name',
                'rfqs.request_date',
                'response_status.label as status_label',
                'response_status.value as status_value',
                'recipients.responded_at',
            ]);

        $paidPayments = DB::table('rfq_payment_transactions')
            ->select('quotation_id')
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount")
            ->groupBy('quotation_id');

        $paidShipmentRecords = DB::table('quotations as quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoinSub($paidPayments, 'paid_payments', 'paid_payments.quotation_id', '=', 'quotations.id')
            ->leftJoin('rfq_goods_receipts as receipts', 'receipts.quotation_id', '=', 'quotations.id')
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->where('quotations.total_amount', '>', 0)
            ->whereRaw('COALESCE(paid_payments.paid_amount, 0) > 0')
            ->orderByDesc(DB::raw('COALESCE(receipts.supplier_delivery_response_at, receipts.received_at, quotations.supplier_transferred_at, quotations.updated_at)'))
            ->limit(3)
            ->get([
                'rfqs.rfq_number',
                'businesses.business_name',
                'quotations.supplier_transfer_status',
                'quotations.supplier_transferred_at',
                'quotations.updated_at',
                'receipts.supplier_delivery_response',
                'receipts.supplier_delivery_response_at',
                'receipts.received_at',
            ])
            ->map(function ($row): object {
                $responses = [
                    'confirm_remaining_delivery' => 'Confirmed remaining delivery',
                    'partial_delivery' => 'Partial delivery',
                    'unable_to_deliver_now' => 'Unable to deliver now',
                ];
                $row->status_label = $responses[$row->supplier_delivery_response]
                    ?? ($row->supplier_delivery_response ? str($row->supplier_delivery_response)->replace('_', ' ')->title() : ($row->supplier_transfer_status === 'transferred' ? 'Transferred' : 'Ready to ship'));
                $row->reference = $row->rfq_number;
                $row->source_label = 'Shipment & delivery';
                $row->activity_date = $row->supplier_delivery_response_at
                    ?? $row->received_at
                    ?? $row->supplier_transferred_at
                    ?? $row->updated_at;

                return $row;
            });

        $replacementRecords = DB::table('rfq_damage_replacement_deliveries as replacements')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'replacements.goods_receipt_id')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('replacements.supplier_profile_id', $supplierProfileId)
            ->orderByDesc(DB::raw('COALESCE(replacements.received_at, replacements.shipped_at)'))
            ->limit(3)
            ->get([
                'replacements.reference',
                'replacements.status',
                'replacements.shipped_at',
                'replacements.received_at',
                'businesses.business_name',
            ])
            ->map(fn ($row): object => (object) [
                'reference' => $row->reference,
                'business_name' => $row->business_name,
                'status_label' => 'Replacement · ' . str($row->status)->replace('_', ' ')->title(),
                'source_label' => 'Replacement delivery',
                'activity_date' => $row->received_at ?? $row->shipped_at,
            ]);

        $recordedShipments = DB::table('shipments as shipments')
            ->join('purchase_orders as orders', 'orders.id', '=', 'shipments.purchase_order_id')
            ->join('master_data_items as shipment_status', 'shipment_status.id', '=', 'shipments.shipment_status_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'orders.business_id')
            ->where('orders.supplier_profile_id', $supplierProfileId)
            ->orderByDesc(DB::raw('COALESCE(shipments.delivered_at, shipments.dispatched_at, shipments.created_at)'))
            ->limit(3)
            ->get([
                'shipments.shipment_number',
                'shipments.delivered_at',
                'shipments.dispatched_at',
                'shipments.created_at',
                'businesses.business_name',
                'shipment_status.label as shipment_status_label',
                'shipment_status.value as shipment_status_value',
            ])
            ->map(fn ($row): object => (object) [
                'reference' => $row->shipment_number,
                'business_name' => $row->business_name,
                'status_label' => $row->shipment_status_label ?? $row->shipment_status_value,
                'source_label' => 'Shipment',
                'activity_date' => $row->delivered_at ?? $row->dispatched_at ?? $row->created_at,
            ]);

        $recentShipmentDeliveries = $paidShipmentRecords
            ->concat($replacementRecords)
            ->concat($recordedShipments)
            ->sortByDesc('activity_date')
            ->take(3)
            ->values();

        $ordersQuery = DB::table('purchase_orders')
            ->where('supplier_profile_id', $supplierProfileId);

        $recentOrders = (clone $ordersQuery)
            ->leftJoin('businesses', 'businesses.id', '=', 'purchase_orders.business_id')
            ->join('master_data_items as order_status', 'order_status.id', '=', 'purchase_orders.order_status_id')
            ->orderByDesc('purchase_orders.order_date')
            ->limit(3)
            ->get([
                'purchase_orders.po_number',
                'purchase_orders.order_date',
                'purchase_orders.total_amount',
                'businesses.business_name',
                'order_status.label as status_label',
                'order_status.value as status_value',
            ]);

        return [
            'listingCount' => DB::table('supplier_material_listings')
                ->where('supplier_profile_id', $supplierProfileId)
                ->count(),
            'openRequestCount' => (clone $requestQuery)->whereNull('recipients.responded_at')->count(),
            'respondedRequestCount' => (clone $requestQuery)->whereNotNull('recipients.responded_at')->count(),
            'orderCount' => (clone $ordersQuery)->count(),
            'requestActivity' => $requestActivity,
            'recentShipmentDeliveries' => $recentShipmentDeliveries,
            'recentRequests' => $recentRequests,
            'recentOrders' => $recentOrders,
        ];
    }
}
