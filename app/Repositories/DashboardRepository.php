<?php

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/** Read models and dashboard aggregates. */
class DashboardRepository
{
    public function platformCounts(): array
    {
        return [
            'businesses' => DB::table('businesses')->count(),
            'suppliers' => DB::table('supplier_profiles')->count(),
            'listings' => DB::table('supplier_material_listings')->count(),
            'notifications' => DB::table('notifications')->count(),
        ];
    }

    public function platformNotifications()
    {
        return DB::table('notifications as notifications')
            ->join('users', 'users.id', '=', 'notifications.user_id')
            ->leftJoin('master_data_items as types', 'types.id', '=', 'notifications.notification_type_id')
            ->select([
                'notifications.title', 'notifications.message', 'notifications.created_at',
                'notifications.read_at', 'users.first_name', 'users.last_name',
                'types.value as notification_type',
            ])
            ->latest('notifications.created_at')->limit(6)->get();
    }

    public function paymentPreferenceLabel(?string $preference): string
    {
        return match ($preference) {
            'payment_on_delivery' => 'Payment on Delivery',
            'full_advance' => 'Full Advance',
            'partial_advance' => '50% Advance, 50% on Delivery',
            'credit' => 'Credit',
            'custom' => 'Custom',
            default => $preference ?? '',
        };
    }

    public function businessOwnerPurchaseOrderQuery(int $ownerUserId): Builder
    {
        return DB::table('purchase_orders as purchase_orders')
            ->join(
                'businesses as businesses',
                'businesses.id',
                '=',
                'purchase_orders.business_id'
            )
            ->join(
                'supplier_profiles as suppliers',
                'suppliers.id',
                '=',
                'purchase_orders.supplier_profile_id'
            )
            ->leftJoin(
                'users as supplier_users',
                'supplier_users.id',
                '=',
                'suppliers.user_id'
            )
            ->leftJoin(
                'master_data_items as statuses',
                'statuses.id',
                '=',
                'purchase_orders.order_status_id'
            )
            ->where('businesses.owner_user_id', $ownerUserId)
            ->select([
                'purchase_orders.id',
                'purchase_orders.business_id',
                'purchase_orders.po_number',
                'purchase_orders.order_date',
                'purchase_orders.expected_delivery_date',
                'purchase_orders.total_amount',
                'purchase_orders.notes',
                'businesses.business_name',
                'suppliers.supplier_name',
                'supplier_users.email as supplier_email',
                'statuses.key as status_key',
                'statuses.value as status_label',
            ]);
    }

    public function businessOwnerPurchaseOrderOverview(int $ownerUserId): array
    {
        $orders = $this->businessOwnerPurchaseOrderQuery($ownerUserId);

        $monthlyValues = array_fill(1, 12, 0.0);

        $yearOrders = (clone $orders)
            ->whereBetween('purchase_orders.order_date', [
                now()->startOfYear()->toDateString(),
                now()->endOfYear()->toDateString(),
            ])
            ->get([
                'purchase_orders.order_date',
                'purchase_orders.total_amount',
            ]);

        foreach ($yearOrders as $order) {
            $month = (int) \Illuminate\Support\Carbon::parse(
                $order->order_date
            )->format('n');

            $monthlyValues[$month] += (float) $order->total_amount / 1_000_000;
        }

        return [
            'total_value' => (float) (clone $orders)
                ->sum('purchase_orders.total_amount'),
            'total_orders' => (clone $orders)
                ->count('purchase_orders.id'),
            'monthly_values' => $monthlyValues,
            'orders' => (clone $orders)
                ->orderByDesc('purchase_orders.order_date')
                ->orderByDesc('purchase_orders.id')
                ->limit(3)
                ->get(),
        ];
    }

    public function reportsAnalyticsData(): array
    {
        $periodStart = now()->startOfMonth()->subMonths(5);

        $monthlyActivity = collect(range(0, 5))
            ->map(function (int $offset) use ($periodStart): array {
                $month = $periodStart->copy()->addMonths($offset);

                return [
                    'key' => $month->format('Y-m'),
                    'label' => $month->format('M'),
                    'businesses' => 0,
                    'suppliers' => 0,
                    'listings' => 0,
                ];
            })
            ->keyBy('key')
            ->all();

        foreach ([
            'businesses' => 'businesses',
            'suppliers' => 'supplier_profiles',
            'listings' => 'supplier_material_listings',
        ] as $activityKey => $table) {
            DB::table($table)
                ->whereBetween('created_at', [$periodStart, now()])
                ->pluck('created_at')
                ->each(function ($createdAt) use (&$monthlyActivity, $activityKey): void {
                    $monthKey = \Illuminate\Support\Carbon::parse(
                        $createdAt
                    )->format('Y-m');

                    if (isset($monthlyActivity[$monthKey])) {
                        $monthlyActivity[$monthKey][$activityKey]++;
                    }
                });
        }

        $monthlyActivity = collect($monthlyActivity)
            ->map(function (array $month): array {
                $month['total'] = $month['businesses']
                    + $month['suppliers']
                    + $month['listings'];

                return $month;
            })
            ->values();

        return [
            'metrics' => [
                [
                    'label' => 'Businesses',
                    'value' => DB::table('businesses')->count(),
                ],
                [
                    'label' => 'Supplier profiles',
                    'value' => DB::table('supplier_profiles')->count(),
                ],
                [
                    'label' => 'Material listings',
                    'value' => DB::table('supplier_material_listings')->count(),
                ],
            ],
            'monthly_activity' => $monthlyActivity,
        ];
    }
}
