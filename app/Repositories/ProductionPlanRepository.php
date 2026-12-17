<?php

namespace App\Repositories;

use App\Contracts\ProductionPlanInterface;
use App\Models\AssignedProductionPlan;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionPlanRepository extends BaseRepository implements ProductionPlanInterface
{
    public function __construct()
    {
        parent::__construct('AssignedProductionPlan');
    }

    public function create(array $data): AssignedProductionPlan
    {
        return $this->model->newQuery()->create($data);
    }

    public function update(int $id, array $data): AssignedProductionPlan
    {
        $plan = $this->model->newQuery()->findOrFail($id);
        $plan->update($data);
        return $plan->refresh();
    }

    public function findForOwner(int $planId, int $ownerUserId): AssignedProductionPlan
    {
        return $this->model->newQuery()->where('business_owner_id', $ownerUserId)->findOrFail($planId);
    }

    public function findForUser(int $planId, int $userId): AssignedProductionPlan
    {
        return $this->model->newQuery()
            ->addSelect(['daily_outputs_sum_quantity_completed' => DB::table('production_plan_daily_outputs')
                ->selectRaw('COALESCE(SUM(quantity_completed), 0)')
                ->whereColumn('production_plan_id', 'assigned_production_plans.id')])
            ->where('id', $planId)
            ->where(fn ($query) => $query->where('business_owner_id', $userId)->orWhere('employee_id', $userId))
            ->firstOrFail();
    }

    public function updateForOwner(int $planId, int $ownerUserId, array $data): AssignedProductionPlan
    {
        $this->assertApprovedEmployee($ownerUserId, (int) $data['employee_id']);
        $plan = $this->findForOwner($planId, $ownerUserId);
        $plan->update($data);
        return $plan->refresh();
    }

    public function allByRole(string $role)
    {
        return $this->model->newQuery()->where('business_owner_id', auth()->id())
            ->with($this->eagerLoads)->latest()->paginate(15);
    }
    public function approvedEmployees(int $ownerUserId): array
    {
        return DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->join('users', 'users.id', '=', 'requests.user_id')
            ->join('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->where('requests.business_owner_id', $ownerUserId)
            ->where('roles.name', 'employer')
            ->where('categories.key', 'status')->where('statuses.key', 'approved')
            ->select('users.id', 'users.first_name', 'users.middle_name', 'users.last_name', 'users.email', 'users.phone', 'requests.reviewed_at')
            ->distinct()->orderBy('users.first_name')->get()
            ->map(fn ($employee) => [
                'id' => (int) $employee->id,
                'employee_code' => 'EMP-' . str_pad((string) $employee->id, 4, '0', STR_PAD_LEFT),
                'name' => trim(implode(' ', array_filter([$employee->first_name, $employee->middle_name, $employee->last_name]))),
                'email' => $employee->email,
                'phone' => $employee->phone ?? '—',
                'role' => 'Production & Inventory Manager',
                'joined_date' => $employee->reviewed_at ? substr((string) $employee->reviewed_at, 0, 10) : null,
                'status' => 'Active',
            ])
            ->all();
    }

    public function productsForOwner(int $ownerUserId): array
    {
        $products = DB::table('products')
            ->join('businesses', 'businesses.id', '=', 'products.business_id')
            ->join('master_data_items as product_statuses', 'product_statuses.id', '=', 'products.product_status_id')
            ->join('master_data_categories as product_status_categories', 'product_status_categories.id', '=', 'product_statuses.master_data_category_id')
            ->where('businesses.owner_user_id', $ownerUserId)
            ->where('product_status_categories.key', 'status')
            ->where('product_statuses.key', 'active')
            ->orderBy('products.product_name')
            ->get(['products.id', 'products.product_name', 'products.product_code']);

        return $products->map(function ($product): array {
            $variants = DB::table('product_variants')
                ->join('master_data_items as variant_statuses', 'variant_statuses.id', '=', 'product_variants.variant_status_id')
                ->join('master_data_categories as variant_status_categories', 'variant_status_categories.id', '=', 'variant_statuses.master_data_category_id')
                ->where('product_variants.product_id', $product->id)
                ->where('variant_status_categories.key', 'status')
                ->where('variant_statuses.key', 'active')
                ->orderBy('product_variants.sku')
                ->get(['product_variants.id', 'product_variants.sku', 'product_variants.size', 'product_variants.color'])
                ->map(fn ($variant): array => [
                    'id' => (int) $variant->id,
                    'label' => implode(' · ', array_filter([$variant->sku, $variant->size, $variant->color])),
                ])->all();

            return [
                'id' => (int) $product->id,
                'name' => $product->product_name,
                'code' => $product->product_code,
                'variants' => $variants,
            ];
        })->all();
    }

    public function createAssignedPlan(int $ownerUserId, array $data): AssignedProductionPlan
    {
        $this->assertApprovedEmployee($ownerUserId, (int) $data['employee_id']);

        return DB::transaction(function () use ($ownerUserId, $data): AssignedProductionPlan {
            $product = ! empty($data['product_id'])
                ? $this->productSnapshot($ownerUserId, $data)
                : [
                    'product_id' => null,
                    'variant_id' => null,
                    'product_name' => trim((string) $data['product_name']),
                    'product_variant_label' => implode(' · ', array_filter([
                        ! empty($data['product_size']) ? 'Size: ' . trim($data['product_size']) : null,
                        ! empty($data['product_color']) ? 'Color: ' . trim($data['product_color']) : null,
                    ])),
                ];
            $configurationMaterials = collect($data['configurations'] ?? [])->flatMap(function (array $configuration): array {
                return collect($configuration['materials'] ?? [])->map(fn (array $material): array => $material + [
                    'product_size' => $configuration['size'] ?? null,
                    'product_color' => $configuration['color'] ?? null,
                ])->all();
            })->all();
            $materials = $this->materialSnapshots($ownerUserId, $configurationMaterials);
            foreach ($materials as $index => &$materialSnapshot) {
                $materialSnapshot['size'] = $configurationMaterials[$index]['product_size'] ?: null;
                $materialSnapshot['color'] = $configurationMaterials[$index]['product_color'] ?: null;
            }
            unset($materialSnapshot);

            return $this->model->newQuery()->create([
                'business_owner_id' => $ownerUserId,
                'employee_id' => $data['employee_id'],
                'plan_number' => 'PP-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'product_name' => $product['product_name'],
                'product_id' => $product['product_id'],
                'variant_id' => $product['variant_id'],
                'product_variant_label' => $product['product_variant_label'],
                'quantity' => collect($data['configurations'] ?? [])->sum(fn (array $configuration): int => (int) $configuration['quantity']),
                'priority' => $data['priority'],
                'start_date' => $data['start_date'],
                'expected_completion_date' => $data['expected_completion_date'],
                'materials' => $materials,
                'instructions' => $data['instructions'] ?? null,
                'status' => 'scheduled',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });
    }

    private function productSnapshot(int $ownerUserId, array $data): array
    {
        $product = DB::table('products')
            ->join('businesses', 'businesses.id', '=', 'products.business_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'products.product_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('businesses.owner_user_id', $ownerUserId)
            ->where('categories.key', 'status')->where('statuses.key', 'active')
            ->where('products.id', (int) $data['product_id'])
            ->select('products.id', 'products.product_name')->first();

        if (! $product) {
            throw ValidationException::withMessages(['product_id' => 'Select an active product from your business.']);
        }

        return [
            'product_id' => (int) $product->id,
            'variant_id' => null,
            'product_name' => $product->product_name,
            'product_variant_label' => null,
        ];
    }

    public function rawMaterialsForOwner(int $ownerUserId): array
    {
        return DB::table('raw_materials as materials')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'materials.measurement_unit_id')
            ->where('materials.business_owner_id', $ownerUserId)
            ->orderBy('materials.material_name')
            ->get([
                'materials.id', 'materials.material_name', 'materials.material_code',
                'materials.total_stock', 'units.unit_symbol', 'units.unit_name',
            ])->map(fn ($material): array => [
                'id' => (int) $material->id,
                'name' => $material->material_name,
                'code' => $material->material_code,
                'unit' => $material->unit_symbol ?: $material->unit_name ?: '',
                'stock' => (float) $material->total_stock,
            ])->all();
    }

    private function materialSnapshots(int $ownerUserId, array $materials): array
    {
        $requestedByStock = [];

        return collect($materials)->map(function (array $material, int $index) use ($ownerUserId, &$requestedByStock): array {
            $stock = DB::table('raw_materials as materials')
                ->leftJoin('measurement_units as units', 'units.id', '=', 'materials.measurement_unit_id')
                ->where('materials.business_owner_id', $ownerUserId)
                ->where('materials.id', (int) ($material['raw_material_id'] ?? 0))
                ->first([
                    'materials.id', 'materials.material_name', 'materials.total_stock', 'units.unit_symbol', 'units.unit_name',
                ]);

            if (! $stock) {
                throw ValidationException::withMessages([
                    'materials' => 'Choose a raw material that belongs to this business.',
                ]);
            }

            $quantity = (float) $material['quantity'];
            $alreadyRequested = (float) ($requestedByStock[$stock->id] ?? 0);
            $available = (float) $stock->total_stock;
            if ($alreadyRequested + $quantity > $available + 0.0001) {
                throw ValidationException::withMessages([
                    "materials.{$index}.quantity" => 'Required quantity exceeds available stock. Available: ' . number_format(max(0, $available - $alreadyRequested), 3) . ' ' . ($stock->unit_symbol ?: $stock->unit_name ?: '') . '.',
                ]);
            }
            $requestedByStock[$stock->id] = $alreadyRequested + $quantity;

            return [
                'raw_material_id' => (int) $stock->id,
                'name' => $stock->material_name,
                'quantity' => $quantity,
                'unit' => $stock->unit_symbol ?: $stock->unit_name ?: '',
            ];
        })->values()->all();
    }

    private function assertApprovedEmployee(int $ownerUserId, int $employeeId): void
    {
        $isApprovedEmployee = DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->join('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->where('requests.business_owner_id', $ownerUserId)->where('requests.user_id', $employeeId)
            ->where('roles.name', 'employer')
            ->where('categories.key', 'status')->where('statuses.key', 'approved')->exists();

        if (! $isApprovedEmployee) {
            throw ValidationException::withMessages(['employee_id' => 'Select an employee approved to join your business.']);
        }
    }

    public function plansForOwner(int $ownerUserId): array
    {
        return $this->planQuery()->where('plans.business_owner_id', $ownerUserId)->latest('plans.created_at')->get()->map(fn ($plan) => $this->formatPlan($plan))->all();
    }

    public function finishedGoodsForOwner(int $ownerUserId): array
    {
        return DB::table('assigned_production_plans as plans')
            ->join('production_plan_daily_outputs as outputs', 'outputs.production_plan_id', '=', 'plans.id')
            ->join('users as employees', 'employees.id', '=', 'plans.employee_id')
            ->where('plans.business_owner_id', $ownerUserId)
            ->where('plans.status', 'completed')
            ->whereNotNull('plans.finished_goods_transferred_at')
            ->groupBy('plans.id', 'plans.plan_number', 'plans.product_name', 'plans.product_variant_label', 'plans.finished_goods_transfer_status', 'employees.first_name', 'employees.middle_name', 'employees.last_name')
            ->orderByDesc(DB::raw('MAX(outputs.work_date)'))
            ->get([
                'plans.id', 'plans.plan_number', 'plans.product_name', 'plans.product_variant_label',
                'plans.finished_goods_transfer_status',
                'employees.first_name', 'employees.middle_name', 'employees.last_name',
            ])
            ->map(function ($transfer): array {
                $totals = DB::table('production_plan_daily_outputs')->where('production_plan_id', $transfer->id)
                    ->selectRaw('SUM(quantity_completed) as quantity, MAX(work_date) as work_date')->first();

                return [
                    'id' => (int) $transfer->id,
                    'work_date' => (string) $totals->work_date,
                    'quantity' => (int) $totals->quantity,
                    'plan_number' => $transfer->plan_number,
                    'product' => $transfer->product_name,
                    'variant' => $transfer->product_variant_label,
                    'status' => $transfer->finished_goods_transfer_status ?: 'pending',
                    'employee' => trim(implode(' ', array_filter([$transfer->first_name, $transfer->middle_name, $transfer->last_name]))),
                ];
            })->all();
    }

    public function respondToFinishedGoodsTransfer(int $planId, int $ownerUserId, string $decision): void
    {
        if (! in_array($decision, ['accepted', 'rejected'], true)) {
            throw ValidationException::withMessages(['decision' => 'Choose accept or reject for this transfer.']);
        }

        DB::transaction(function () use ($planId, $ownerUserId, $decision): void {
            $plan = DB::table('assigned_production_plans')->where('id', $planId)
                ->where('business_owner_id', $ownerUserId)->lockForUpdate()->first();
            abort_unless($plan && $plan->finished_goods_transferred_at !== null, 404);

            if ($plan->finished_goods_transfer_status !== 'pending') {
                throw ValidationException::withMessages(['decision' => 'This finished goods transfer has already been reviewed.']);
            }

            DB::table('assigned_production_plans')->where('id', $planId)->update([
                'finished_goods_transfer_status' => $decision,
                'updated_at' => now(),
            ]);
        });
    }

    public function plansForEmployee(int $employeeId): array
    {
        return $this->planQuery()->where('plans.employee_id', $employeeId)->latest('plans.created_at')->get()->map(fn ($plan) => $this->formatPlan($plan))->all();
    }

    public function deleteForOwner(int $planId, int $ownerUserId): void
    {
        $deleted = DB::table('assigned_production_plans')
            ->where('id', $planId)
            ->where('business_owner_id', $ownerUserId)
            ->delete();

        abort_unless($deleted, 404);
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findForOwner($id, (int) auth()->id())->delete();
    }

    public function recordDailyOutput(int $planId, int $employeeId, string $workDate, int $quantity): void
    {
        DB::transaction(function () use ($planId, $employeeId, $workDate, $quantity): void {
            $plan = DB::table('assigned_production_plans')->where('id', $planId)
                ->where('employee_id', $employeeId)->lockForUpdate()->first();
            abort_unless($plan, 404);

            $completed = (int) DB::table('production_plan_daily_outputs')
                ->where('production_plan_id', $planId)->sum('quantity_completed');
            $remaining = max(0, (int) $plan->quantity - $completed);
            if ($quantity > $remaining) {
                throw ValidationException::withMessages([
                    'quantity_completed' => 'The recorded output cannot exceed the remaining plan quantity of ' . number_format($remaining) . ' pieces.',
                ]);
            }

            DB::table('production_plan_daily_outputs')->insert([
                'production_plan_id' => $planId,
                'employee_id' => $employeeId,
                'work_date' => $workDate,
                'quantity_completed' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $updatedTotal = $completed + $quantity;
            DB::table('assigned_production_plans')->where('id', $planId)->update([
                'status' => $updatedTotal >= (int) $plan->quantity ? 'completed' : 'in_progress',
                'updated_at' => now(),
            ]);
        });
    }

    public function materialUsageForEmployee(int $employeeId): array
    {
        return DB::table('assigned_production_plans as plans')->where('plans.employee_id', $employeeId)
            ->orderByDesc('plans.created_at')->get(['plans.id', 'plans.business_owner_id', 'plans.plan_number', 'plans.product_name', 'plans.quantity', 'plans.materials', 'plans.status'])
            ->map(function ($plan) use ($employeeId): array {
                $materials = json_decode($plan->materials ?: '[]', true) ?: [];
                $stockOptions = DB::table('raw_materials as inventory')
                    ->leftJoin('measurement_units as units', 'units.id', '=', 'inventory.measurement_unit_id')
                    ->where('inventory.business_owner_id', (int) $plan->business_owner_id)
                    ->orderBy('inventory.material_name')
                    ->get([
                        'inventory.id', 'inventory.material_name', 'inventory.total_stock',
                        'units.unit_symbol', 'units.unit_name',
                    ])->map(fn ($stock): array => [
                        'id' => (int) $stock->id,
                        'name' => $stock->material_name,
                        'unit' => $stock->unit_symbol ?: $stock->unit_name ?: '',
                        'total_stock' => (float) $stock->total_stock,
                    ])->all();
                foreach ($materials as $index => &$material) {
                    $material['index'] = $index;
                    $material['quantity'] = (float) ($material['quantity'] ?? $material['perUnit'] ?? 0);
                    $material['required'] = $material['quantity'];
                    $material['used'] = (float) DB::table('assigned_plan_material_usages')->where('production_plan_id', $plan->id)->where('material_index', $index)->sum('quantity_used');
                    $material['remaining'] = max(0, $material['required'] - $material['used']);
                    $material['unit'] = (string) ($material['unit'] ?? '');
                    $stock = $this->findStockMaterial((int) $plan->business_owner_id, (string) ($material['name'] ?? ''), $material['unit']);
                    $material['stock_material_id'] = $stock ? (int) $stock->id : null;
                    $material['stock_options'] = $stockOptions;
                    $material['stock_available'] = $stock ? (float) $stock->total_stock : null;
                    $material['reorder_level'] = $stock ? (float) $stock->reorder_level : 0.0;
                    $material['reorder_level'] = $stock ? (float) $stock->reorder_level : 0.0;
                }
                unset($material);

                $history = DB::table('assigned_plan_material_usages')->where('production_plan_id', $plan->id)->where('employee_id', $employeeId)
                    ->latest('used_on')->latest('id')->get(['material_name', 'quantity_used', 'unit', 'used_on', 'notes'])
                    ->map(fn ($entry) => (array) $entry)->all();

                return ['id' => (int) $plan->id, 'plan_number' => $plan->plan_number, 'product_name' => $plan->product_name, 'status' => $plan->status, 'materials' => $materials, 'history' => $history];
            })->all();
    }

    public function recordMaterialUsage(int $planId, int $employeeId, int $materialIndex, float $quantity, string $usedOn, ?string $notes): void
    {
        DB::transaction(function () use ($planId, $employeeId, $materialIndex, $quantity, $usedOn, $notes): void {
            $plan = DB::table('assigned_production_plans')->where('id', $planId)->where('employee_id', $employeeId)->lockForUpdate()->first();
            abort_unless($plan, 404);
            $materials = json_decode($plan->materials ?: '[]', true) ?: [];
            abort_unless(isset($materials[$materialIndex]), 404);
            $material = $materials[$materialIndex];
            $name = (string) ($material['name'] ?? '');
            $unit = (string) ($material['unit'] ?? '');
            $max = (float) ($material['quantity'] ?? $material['perUnit'] ?? 0);
            $alreadyUsed = (float) DB::table('assigned_plan_material_usages')->where('production_plan_id', $planId)->where('material_index', $materialIndex)->sum('quantity_used');
            if ($quantity > $max - $alreadyUsed + 0.0001) {
                throw ValidationException::withMessages(['quantity' => 'Usage cannot exceed the remaining planned quantity (' . number_format(max(0, $max - $alreadyUsed), 3) . ' ' . $unit . ').']);
            }

            $stockMaterial = $this->findStockMaterial((int) $plan->business_owner_id, $name, $unit, true);
            if (! $stockMaterial) {
                throw ValidationException::withMessages([
                    'quantity' => "No stock balance matches {$name} ({$unit}). Check that the production plan material name and unit match the business raw material.",
                ]);
            }
            $available = (float) $stockMaterial->total_stock;
            if ($quantity > $available + 0.0001) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient business stock. Available: ' . number_format($available, 3) . ' ' . $unit . '.',
                ]);
            }

            DB::table('raw_materials')->where('id', $stockMaterial->id)
                ->decrement('total_stock', $quantity, ['updated_at' => now()]);

            DB::table('assigned_plan_material_usages')->insert([
                'production_plan_id' => $planId, 'employee_id' => $employeeId, 'material_index' => $materialIndex,
                'material_name' => $name, 'quantity_used' => $quantity, 'unit' => $unit, 'used_on' => $usedOn,
                'notes' => $notes, 'created_at' => now(), 'updated_at' => now(),
            ]);
        });
    }

    public function recordProductionProgress(
        int $planId,
        int $employeeId,
        ?string $workDate,
        ?int $outputQuantity,
        ?string $usedOn,
        array $materialUsage,
        ?string $notes,
        array $stockSelections = []
    ): void {
        DB::transaction(function () use ($planId, $employeeId, $workDate, $outputQuantity, $usedOn, $materialUsage, $notes, $stockSelections): void {
            $plan = DB::table('assigned_production_plans')
                ->where('id', $planId)
                ->where('employee_id', $employeeId)
                ->lockForUpdate()
                ->first();
            abort_unless($plan, 404);

            $recordedOutput = false;
            if ($outputQuantity !== null && $outputQuantity > 0) {
                $completed = (int) DB::table('production_plan_daily_outputs')
                    ->where('production_plan_id', $planId)
                    ->sum('quantity_completed');
                $remaining = max(0, (int) $plan->quantity - $completed);
                if ($outputQuantity > $remaining) {
                    throw ValidationException::withMessages([
                        'quantity_completed' => 'The recorded output cannot exceed the remaining plan quantity of ' . number_format($remaining) . ' pieces.',
                    ]);
                }

                DB::table('production_plan_daily_outputs')->insert([
                    'production_plan_id' => $planId,
                    'employee_id' => $employeeId,
                    'work_date' => $workDate,
                    'quantity_completed' => $outputQuantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $updatedTotal = $completed + $outputQuantity;
                DB::table('assigned_production_plans')->where('id', $planId)->update([
                    'status' => $updatedTotal >= (int) $plan->quantity ? 'completed' : 'in_progress',
                    'updated_at' => now(),
                ]);
                $recordedOutput = true;
            }

            $materials = json_decode($plan->materials ?: '[]', true) ?: [];
            $recordedUsage = false;
            foreach ($materialUsage as $materialIndex => $quantity) {
                $quantity = (float) $quantity;
                if ($quantity <= 0) {
                    continue;
                }

                if (! isset($materials[$materialIndex])) {
                    abort(404);
                }

                $material = $materials[$materialIndex];
                $name = (string) ($material['name'] ?? '');
                $unit = (string) ($material['unit'] ?? '');
                $required = (float) ($material['quantity'] ?? $material['perUnit'] ?? 0);
                $alreadyUsed = (float) DB::table('assigned_plan_material_usages')
                    ->where('production_plan_id', $planId)
                    ->where('material_index', $materialIndex)
                    ->sum('quantity_used');
                $remaining = max(0, $required - $alreadyUsed);

                if ($quantity > $remaining + 0.0001) {
                    throw ValidationException::withMessages([
                        "material_usage.{$materialIndex}" => 'Usage cannot exceed the remaining planned quantity (' . number_format($remaining, 3) . ' ' . $unit . ').',
                    ]);
                }

                $stockMaterial = $this->selectedStockMaterial(
                    (int) $plan->business_owner_id,
                    $name,
                    $unit,
                    isset($stockSelections[$materialIndex]) ? (int) $stockSelections[$materialIndex] : null
                );
                if (! $stockMaterial) {
                    throw ValidationException::withMessages([
                        "material_usage.{$materialIndex}" => "No stock balance matches {$name} ({$unit}). Check that the production plan material name and unit match the business raw material.",
                    ]);
                }
                $available = (float) $stockMaterial->total_stock;
                if ($quantity > $available + 0.0001) {
                    throw ValidationException::withMessages([
                        "material_usage.{$materialIndex}" => 'Insufficient business stock. Available: ' . number_format($available, 3) . ' ' . $unit . '.',
                    ]);
                }

                DB::table('raw_materials')->where('id', $stockMaterial->id)
                    ->decrement('total_stock', $quantity, ['updated_at' => now()]);

                DB::table('assigned_plan_material_usages')->insert([
                    'production_plan_id' => $planId,
                    'employee_id' => $employeeId,
                    'material_index' => $materialIndex,
                    'material_name' => $name,
                    'quantity_used' => $quantity,
                    'unit' => $unit,
                    'used_on' => $usedOn,
                    'notes' => $notes,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $recordedUsage = true;
            }

            if (! $recordedOutput && ! $recordedUsage) {
                throw ValidationException::withMessages([
                    'quantity_completed' => 'Enter a daily output or at least one material quantity.',
                ]);
            }
        });
    }

    private function findStockMaterial(int $businessOwnerId, string $name, string $unit, bool $lock = false): ?object
    {
        if (trim($name) === '' || trim($unit) === '') {
            return null;
        }

        $stockRows = DB::table('raw_materials as inventory')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'inventory.measurement_unit_id')
            ->where('inventory.business_owner_id', $businessOwnerId)
            ->whereRaw('LOWER(TRIM(inventory.material_name)) = ?', [mb_strtolower(trim($name))])
            ->when($lock, fn ($query) => $query->lockForUpdate())
            ->get([
                'inventory.id', 'inventory.total_stock', 'inventory.reorder_level',
                'units.unit_symbol', 'units.unit_name',
            ]);

        $requestedUnit = $this->normalizeUnit($unit);

        return $stockRows->first(fn ($stock): bool => in_array($requestedUnit, [
            $this->normalizeUnit((string) $stock->unit_symbol),
            $this->normalizeUnit((string) $stock->unit_name),
        ], true));
    }

    private function selectedStockMaterial(int $businessOwnerId, string $name, string $unit, ?int $stockMaterialId): ?object
    {
        if ($stockMaterialId === null) {
            return $this->findStockMaterial($businessOwnerId, $name, $unit, true);
        }

        $stock = DB::table('raw_materials as inventory')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'inventory.measurement_unit_id')
            ->where('inventory.business_owner_id', $businessOwnerId)
            ->where('inventory.id', $stockMaterialId)
            ->lockForUpdate()
            ->first([
                'inventory.id', 'inventory.total_stock', 'units.unit_symbol', 'units.unit_name',
            ]);

        if (! $stock) {
            throw ValidationException::withMessages([
                'material_usage' => 'The selected stock material is not available to this business.',
            ]);
        }

        $stockUnits = array_filter([
            $this->normalizeUnit((string) $stock->unit_symbol),
            $this->normalizeUnit((string) $stock->unit_name),
        ]);
        if (! in_array($this->normalizeUnit($unit), $stockUnits, true)) {
            throw ValidationException::withMessages([
                'material_usage' => "The selected stock material uses a different unit than {$name} ({$unit}).",
            ]);
        }

        return $stock;
    }

    private function normalizeUnit(string $unit): string
    {
        $normalized = mb_strtolower(trim($unit));

        return match ($normalized) {
            'pc', 'pcs', 'piece', 'pieces' => 'piece',
            'm', 'meter', 'meters', 'metre', 'metres' => 'meter',
            'kg', 'kgs', 'kilogram', 'kilograms' => 'kg',
            'g', 'gram', 'grams' => 'g',
            'l', 'liter', 'liters', 'litre', 'litres' => 'liter',
            default => $normalized,
        };
    }

    public function productionReportData(int $employeeId): array
    {
        $plans = DB::table('assigned_production_plans as plans')
            ->leftJoinSub(DB::table('production_plan_daily_outputs')->select('production_plan_id')->selectRaw('SUM(quantity_completed) as produced')->groupBy('production_plan_id'), 'output', 'output.production_plan_id', '=', 'plans.id')
            ->where('plans.employee_id', $employeeId)->orderByDesc('plans.created_at')
            ->get(['plans.id', 'plans.plan_number', 'plans.product_name', 'plans.quantity', 'plans.start_date', 'plans.expected_completion_date', 'plans.instructions', 'plans.status', 'output.produced']);

        $reports = $plans->map(function ($plan): array {
            $produced = (int) ($plan->produced ?? 0);
            $status = $produced >= (int) $plan->quantity ? 'Completed' : ($produced > 0 ? 'In Progress' : 'Pending');
            if ($status !== 'Completed' && $plan->expected_completion_date < now()->toDateString()) $status = 'Delayed';

            return ['id' => (int) $plan->id, 'orderNumber' => $plan->plan_number, 'product' => $plan->product_name,
                'planned' => (int) $plan->quantity, 'produced' => $produced, 'status' => $status,
                'startDate' => $plan->start_date, 'dueDate' => $plan->expected_completion_date, 'notes' => $plan->instructions];
        })->all();

        $monthNames = [];
        $targets = [];
        $actuals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthNames[$month] = now()->month($month)->format('M');
            $targets[$month] = 0;
            $actuals[$month] = 0;
        }
        foreach ($plans as $plan) {
            $start = \Illuminate\Support\Carbon::parse($plan->start_date);
            if ((int) $start->year === (int) now()->year) $targets[(int) $start->month] += (int) $plan->quantity;
        }
        $monthlyActuals = DB::table('production_plan_daily_outputs as outputs')
            ->join('assigned_production_plans as plans', 'plans.id', '=', 'outputs.production_plan_id')
            ->where('plans.employee_id', $employeeId)->whereYear('outputs.work_date', now()->year)
            ->selectRaw('MONTH(outputs.work_date) as month_number, SUM(outputs.quantity_completed) as quantity')
            ->groupByRaw('MONTH(outputs.work_date)')->get();
        foreach ($monthlyActuals as $actual) $actuals[(int) $actual->month_number] = (int) $actual->quantity;

        $monthlyOutput = [];
        foreach ($monthNames as $month => $name) {
            if ($targets[$month] || $actuals[$month]) $monthlyOutput[] = ['month' => $name, 'target' => $targets[$month], 'actual' => $actuals[$month]];
        }

        return ['productionReports' => $reports, 'monthlyOutput' => $monthlyOutput];
    }

    private function planQuery()
    {
        return DB::table('assigned_production_plans as plans')->join('users', 'users.id', '=', 'plans.employee_id')
            ->leftJoinSub(DB::table('production_plan_daily_outputs')->select('production_plan_id')->selectRaw('SUM(quantity_completed) as completed_quantity')->groupBy('production_plan_id'), 'daily_output', 'daily_output.production_plan_id', '=', 'plans.id')
            ->select('plans.*', 'users.first_name', 'users.middle_name', 'users.last_name', 'daily_output.completed_quantity');
    }

    private function formatPlan(object $plan): array
    {
        $completed = (int) ($plan->completed_quantity ?? 0);
        $quantity = (int) $plan->quantity;
        $storedStatus = strtolower((string) $plan->status);
        $status = in_array($storedStatus, ['cancelled', 'canceled'], true)
            ? 'cancelled'
            : ($completed >= $quantity ? 'completed' : ($completed > 0 ? 'in_progress' : 'scheduled'));
        if (! in_array($status, ['completed', 'cancelled'], true) && $plan->expected_completion_date < now()->toDateString()) {
            $status = 'delayed';
        }

        return ['id' => (int) $plan->id, 'plan_number' => $plan->plan_number, 'product_name' => $plan->product_name,
                'product_variant_label' => $plan->product_variant_label ?? null,
                'planned_quantity' => (int) $plan->quantity, 'start_date' => $plan->start_date,
                'expected_completion_date' => $plan->expected_completion_date, 'status' => $status,
                'priority' => $plan->priority, 'employee_name' => trim(implode(' ', array_filter([$plan->first_name, $plan->middle_name, $plan->last_name]))),
                'materials' => json_decode($plan->materials ?: '[]', true), 'instructions' => $plan->instructions,
                'completed_quantity' => $completed,
                'progress' => min(100, (int) round($completed * 100 / max(1, $quantity)))];
    }
}
