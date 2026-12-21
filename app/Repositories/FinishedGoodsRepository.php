<?php

namespace App\Repositories;

use App\Contracts\FinishedGoodsInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinishedGoodsRepository extends BaseRepository implements FinishedGoodsInterface
{
    public function __construct()
    {
        parent::__construct('ProductionPlanDailyOutput');
    }

    public function allByRole(string $role)
    {
        // The base controller calls getIndexData() for the employee-scoped
        // stock and history; keep this generic cache payload empty.
        return collect();
    }

    public function transferCompletedPlan(int $planId, int $employeeId): void
    {
        DB::transaction(function () use ($planId, $employeeId): void {
            $plan = DB::table('assigned_production_plans')->where('id', $planId)
                ->where('employee_id', $employeeId)->lockForUpdate()->first();
            abort_unless($plan, 404);

            $completedQuantity = (int) DB::table('production_plan_daily_outputs')
                ->where('production_plan_id', $planId)->sum('quantity_completed');
            if ($plan->status !== 'completed' || $completedQuantity < (int) $plan->quantity) {
                throw ValidationException::withMessages(['transfer' => 'Only a fully completed production plan can be transferred.']);
            }
            if ($plan->finished_goods_transferred_at !== null) {
                throw ValidationException::withMessages(['transfer' => 'This production plan has already been transferred to the business owner.']);
            }

            $transferredAt = now();
            DB::table('assigned_production_plans')->where('id', $planId)->update([
                'finished_goods_transferred_at' => $transferredAt,
                'finished_goods_transfer_status' => 'pending',
                'updated_at' => now(),
            ]);

            $notificationTypeId = DB::table('master_data_items as statuses')
                ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('statuses.key', 'pending')
                ->value('statuses.id');

            if ($notificationTypeId) {
                $employee = DB::table('users')->where('id', $employeeId)->first(['first_name', 'middle_name', 'last_name']);
                $employeeName = trim(implode(' ', array_filter([
                    $employee?->first_name,
                    $employee?->middle_name,
                    $employee?->last_name,
                ]))) ?: 'An employee';

                DB::table('notifications')->insert([
                    'user_id' => $plan->business_owner_id,
                    'notification_type_id' => $notificationTypeId,
                    'title' => 'Finished goods transfer received',
                    'message' => $employeeName . ' transferred ' . $plan->product_name . ' ('
                        . number_format($completedQuantity) . ' units) for review.',
                    'related_type' => 'business_finished_goods_transfer',
                    'related_id' => $planId,
                    'created_at' => $transferredAt,
                ]);
            }
        });
    }

    public function finishedGoodsDataForEmployee(int $employeeId): array
    {
        $plans = DB::table('assigned_production_plans')
            ->where('employee_id', $employeeId)
            ->orderBy('product_name')
            ->get([
                'id',
                'product_id',
                'product_name',
                'product_variant_label',
                'plan_number',
                'quantity',
            ]);

        $products = [];
        $planProductKeys = [];
        foreach ($plans as $plan) {
            $key = $this->productKey($plan->product_id, $plan->product_name, $plan->product_variant_label);
            $products[$key] ??= [
                'key' => $key,
                'product_id' => $plan->product_id ? (int) $plan->product_id : null,
                'name' => $plan->product_name,
                'variant' => $plan->product_variant_label,
                'planned_quantity' => 0,
                'plan_count' => 0,
                'current_stock' => 0,
                'latest_received_at' => null,
            ];
            $products[$key]['planned_quantity'] += (int) $plan->quantity;
            $products[$key]['plan_count']++;
            $planProductKeys[(int) $plan->id] = $key;
        }

        $outputs = DB::table('production_plan_daily_outputs as outputs')
            ->join('assigned_production_plans as plans', 'plans.id', '=', 'outputs.production_plan_id')
            ->where('outputs.employee_id', $employeeId)
            ->where('plans.employee_id', $employeeId)
            ->orderBy('outputs.work_date')
            ->orderBy('outputs.id')
            ->get([
                'outputs.id',
                'outputs.production_plan_id',
                'outputs.work_date',
                'outputs.quantity_completed',
                'plans.product_id',
                'plans.product_name',
                'plans.product_variant_label',
                'plans.plan_number',
                'plans.quantity as plan_quantity',
            ]);

        $runningBalances = [];
        $movements = [];
        $today = now()->toDateString();

        foreach ($outputs as $output) {
            $key = $this->productKey($output->product_id, $output->product_name, $output->product_variant_label);
            $products[$key] ??= [
                'key' => $key,
                'product_id' => $output->product_id ? (int) $output->product_id : null,
                'name' => $output->product_name,
                'variant' => $output->product_variant_label,
                'planned_quantity' => (int) $output->plan_quantity,
                'plan_count' => 1,
                'current_stock' => 0,
                'latest_received_at' => null,
            ];

            $quantity = (int) $output->quantity_completed;
            $isReceived = (string) $output->work_date <= $today;
            $previousStock = (int) ($runningBalances[$key] ?? 0);
            $newStock = $previousStock;

            if ($isReceived) {
                $newStock += $quantity;
                $runningBalances[$key] = $newStock;
                $products[$key]['current_stock'] += $quantity;
                $products[$key]['latest_received_at'] = max(
                    (string) ($products[$key]['latest_received_at'] ?? ''),
                    (string) $output->work_date
                );
            }

            $movements[] = [
                'id' => (int) $output->id,
                'production_plan_id' => (int) $output->production_plan_id,
                'product_key' => $key,
                'product_name' => $output->product_name,
                'variant' => $output->product_variant_label,
                'plan_number' => $output->plan_number,
                'work_date' => (string) $output->work_date,
                'quantity' => $quantity,
                'plan_quantity' => (int) $output->plan_quantity,
                'plan_percent' => min(100, round($quantity * 100 / max(1, (int) $output->plan_quantity), 1)),
                'previous_stock' => $isReceived ? $previousStock : null,
                'new_stock' => $isReceived ? $newStock : null,
                'status' => $isReceived ? 'received' : 'upcoming',
            ];
        }

        $products = collect($products)->sortBy('name')->values()->all();
        $movements = collect($movements)
            ->sortByDesc(fn (array $movement): string => $movement['work_date'] . '-' . str_pad((string) $movement['id'], 12, '0', STR_PAD_LEFT))
            ->values()
            ->all();
        $totalStock = (int) collect($products)->sum('current_stock');

        return [
            'products' => $products,
            'receipts' => $movements,
            'history' => $movements,
            'summary' => [
                'product_count' => count($products),
                'total_stock' => $totalStock,
                'today_received' => (int) collect($movements)
                    ->where('work_date', $today)
                    ->where('status', 'received')
                    ->sum('quantity'),
                'receipt_count' => collect($movements)->where('status', 'received')->count(),
            ],
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function productHistoryForEmployee(int $employeeId, string $productKey): ?array
    {
        $data = $this->finishedGoodsDataForEmployee($employeeId);
        $product = collect($data['products'])->firstWhere('key', $productKey);
        if (!$product) return null;
        return [
            'product' => $product,
            'records' => collect($data['history'])->where('product_key', $productKey)->values(),
            'roleSlug' => $data['roleSlug'],
        ];
    }

    private function productKey(?int $productId, string $name, ?string $variant): string
    {
        return $productId
            ? 'product:' . $productId . ':' . mb_strtolower(trim((string) $variant))
            : 'name:' . mb_strtolower(trim($name)) . ':' . mb_strtolower(trim((string) $variant));
    }
}
