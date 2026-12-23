<?php

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/** Read models and dashboard aggregates. */
class DashboardRepository
{
    public function employeeHasApprovedBusinessAccess(int $userId): bool
    {
        $approvedRequest = DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')
            ->where('statuses.key', 'approved')
            ->where('requests.user_id', $userId)
            ->exists();

        if ($approvedRequest) {
            return true;
        }

        return DB::table('business_memberships as memberships')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'memberships.membership_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')
            ->where('statuses.key', 'active')
            ->where('memberships.user_id', $userId)
            ->whereNull('memberships.left_at')
            ->exists();
    }

    public function employeeBusinessAccessStatus(int $userId): string
    {
        if ($this->employeeHasApprovedBusinessAccess($userId)) {
            return 'approved';
        }

        $latestRequestStatus = DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')
            ->where('requests.user_id', $userId)
            ->orderByDesc('requests.updated_at')
            ->orderByDesc('requests.id')
            ->value('statuses.key');

        if ($latestRequestStatus === null) {
            return 'not_requested';
        }

        if ($latestRequestStatus === 'rejected') {
            $latestRequestReason = DB::table('business_access_requests as requests')
                ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
                ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('requests.user_id', $userId)
                ->orderByDesc('requests.updated_at')
                ->orderByDesc('requests.id')
                ->value('requests.request_reason');

            if ($latestRequestReason === 'Access removed by business owner.') {
                return 'removed';
            }
        }

        return $latestRequestStatus === 'rejected' ? 'rejected' : 'pending';
    }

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

}
