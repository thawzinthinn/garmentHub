<?php

namespace App\Repositories;

use App\Contracts\SalesRecordInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesRecordRepository extends BaseRepository implements SalesRecordInterface
{
    public function __construct()
    {
        parent::__construct('Sale');
    }

    public function dashboardData(int $ownerId): array
    {
        $sales = DB::table('sales as sales')
            ->leftJoin('customers as customers', 'customers.id', '=', 'sales.customer_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'sales.sale_status_id')
            ->leftJoin('sale_items as lines', 'lines.sale_id', '=', 'sales.id')
            ->leftJoin('sale_payments as payments', 'payments.sale_id', '=', 'sales.id')
            ->leftJoin('master_data_items as methods', 'methods.id', '=', 'payments.payment_method_id')
            ->whereIn('sales.business_id', DB::table('businesses')->where('owner_user_id', $ownerId)->select('id'))
            ->groupBy('sales.id', 'sales.sale_number', 'sales.sale_date', 'sales.total_amount', 'sales.notes', 'customers.customer_name', 'statuses.key', 'methods.value')
            ->orderByDesc('sales.sale_date')
            ->orderByDesc('sales.id')
            ->get([
                'sales.id', 'sales.sale_number', 'sales.sale_date', 'sales.total_amount', 'sales.notes',
                'customers.customer_name', 'statuses.key as status', 'methods.value as payment',
                DB::raw('COALESCE(SUM(DISTINCT lines.quantity), 0) as item_quantity'),
            ])
            ->map(fn (object $sale): array => [
                'id' => (int) $sale->id,
                'saleNumber' => $sale->sale_number,
                'customer' => $sale->customer_name ?: $sale->notes ?: 'Walk-in customer',
                'date' => substr((string) $sale->sale_date, 0, 10),
                'items' => number_format((float) $sale->item_quantity, 3, '.', '') . ' units',
                'amount' => (float) $sale->total_amount,
                'payment' => $sale->payment ?: '—',
                'status' => $sale->status,
            ])->all();

        return [
            'sales' => $sales,
            'finishedGoodsVariants' => $this->availableVariantsForOwner($ownerId),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function availableVariantsForOwner(int $ownerId): array
    {
        $produced = DB::table('assigned_production_plans as plans')
            ->join('production_plan_daily_outputs as outputs', 'outputs.production_plan_id', '=', 'plans.id')
            ->where('plans.business_owner_id', $ownerId)
            ->where('plans.finished_goods_transfer_status', 'accepted')
            ->groupBy('plans.variant_id', 'plans.product_name', 'plans.product_variant_label')
            ->select('plans.variant_id', 'plans.product_name', 'plans.product_variant_label')
            ->selectRaw('SUM(outputs.quantity_completed) as produced_quantity');

        $sold = DB::table('sale_items as lines')
            ->join('sales as sales', 'sales.id', '=', 'lines.sale_id')
            ->join('master_data_items as sale_statuses', 'sale_statuses.id', '=', 'sales.sale_status_id')
            ->join('master_data_categories as sale_categories', 'sale_categories.id', '=', 'sale_statuses.master_data_category_id')
            ->join('businesses as businesses', 'businesses.id', '=', 'sales.business_id')
            ->where('businesses.owner_user_id', $ownerId)
            ->where('sale_categories.key', 'order-status')
            ->where('sale_statuses.key', '!=', 'cancelled')
            ->groupBy('lines.variant_id', 'lines.product_name_snapshot', 'lines.variant_label_snapshot')
            ->select('lines.variant_id', 'lines.product_name_snapshot', 'lines.variant_label_snapshot')
            ->selectRaw('SUM(lines.quantity) as sold_quantity');

        $soldRows = $sold->get();

        return $produced->get()->map(function (object $item) use ($soldRows): array {
            $soldQuantity = (float) $soldRows
                ->filter(fn (object $sale): bool => $item->variant_id !== null
                    ? (int) $sale->variant_id === (int) $item->variant_id
                    : $sale->variant_id === null
                        && $sale->product_name_snapshot === $item->product_name
                        && ($sale->variant_label_snapshot ?? '') === ($item->product_variant_label ?? ''))
                ->sum('sold_quantity');
            $available = max(0, (float) $item->produced_quantity - $soldQuantity);

            $variant = $item->variant_id === null
                ? null
                : DB::table('product_variants')->where('id', $item->variant_id)->first(['sku', 'size', 'color', 'selling_price']);

            if ($available <= 0) {
                return null;
            }

            $variantText = $item->product_variant_label
                ?: ($variant ? implode(' / ', array_filter([$variant->size, $variant->color])) : '');
            $sku = $variant?->sku;
            $stockKey = $item->variant_id !== null
                ? 'variant:' . $item->variant_id
                : 'product:' . hash('sha256', $item->product_name . '|' . ($item->product_variant_label ?? ''));

            return [
                'id' => $stockKey,
                'variant_id' => $item->variant_id === null ? null : (int) $item->variant_id,
                'name' => $item->product_name,
                'sku' => $sku,
                'variant' => $variantText,
                'variant_label_snapshot' => $item->product_variant_label,
                'price' => (float) ($variant?->selling_price ?? 0),
                'stock' => $available,
                'label' => trim($item->product_name . ($sku ? ' — ' . $sku : '') . ($variantText ? ' · ' . $variantText : '')),
            ];
        })->filter()->values()->all();
    }

    public function createSale(int $ownerId, int $userId, array $data): void
    {
        DB::transaction(function () use ($ownerId, $userId, $data): void {
            $available = collect($this->availableVariantsForOwner($ownerId))->firstWhere('id', $data['stock_key']);
            abort_unless($available, 404);

            if ($available['variant_id'] !== null) {
                DB::table('product_variants')->where('id', $available['variant_id'])->lockForUpdate()->first();
            } else {
                DB::table('assigned_production_plans')
                    ->where('business_owner_id', $ownerId)
                    ->where('finished_goods_transfer_status', 'accepted')
                    ->where('product_name', $available['name'])
                    ->where('product_variant_label', $available['variant_label_snapshot'])
                    ->lockForUpdate()
                    ->get(['id']);
            }

            if (! $available || (float) $data['quantity'] > (float) $available['stock']) {
                throw ValidationException::withMessages([
                    'quantity' => 'The sale quantity exceeds the available finished goods stock.',
                ]);
            }

            $statusId = $this->masterDataId('order-status', $data['status']);
            $paymentMethodId = $this->masterDataId('payment-method', $data['payment_method']);
            $paymentStatusKey = match ($data['status']) {
                'completed' => 'paid',
                'cancelled' => 'cancelled',
                default => 'pending',
            };
            $paymentStatusId = $this->masterDataId('payment-status', $paymentStatusKey);

            abort_unless($statusId && $paymentMethodId && $paymentStatusId, 409, 'Sales status and payment settings are not configured.');

            $businessId = $available['variant_id'] !== null
                ? DB::table('products')->join('product_variants', 'product_variants.product_id', '=', 'products.id')
                    ->where('product_variants.id', $available['variant_id'])->value('products.business_id')
                : DB::table('businesses')->where('owner_user_id', $ownerId)->value('id');
            abort_unless($businessId, 409, 'Create a business profile before recording a sale.');

            $customer = DB::table('customers')
                ->where('business_id', $businessId)
                ->whereRaw('LOWER(customer_name) = ?', [mb_strtolower(trim($data['customer_name']))])
                ->first(['id']);

            $saleNumber = 'SAL-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $saleId = DB::table('sales')->insertGetId([
                'business_id' => $businessId,
                'customer_id' => $customer?->id,
                'sale_number' => $saleNumber,
                'sale_type_id' => $statusId,
                'sale_status_id' => $statusId,
                'sale_date' => now(),
                'subtotal' => $data['total_amount'],
                'discount_amount' => 0,
                'total_amount' => $data['total_amount'],
                'created_by' => $userId,
                'notes' => $customer ? null : trim($data['customer_name']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $quantity = (float) $data['quantity'];
            $amount = (float) $data['total_amount'];
            DB::table('sale_items')->insert([
                'sale_id' => $saleId,
                'variant_id' => $available['variant_id'],
                'product_name_snapshot' => $available['name'],
                'variant_label_snapshot' => $available['variant'] ?: null,
                'quantity' => $quantity,
                'unit_price' => $amount / $quantity,
                'discount_amount' => 0,
                'line_total' => $amount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('sale_payments')->insert([
                'sale_id' => $saleId,
                'payment_method_id' => $paymentMethodId,
                'payment_status_id' => $paymentStatusId,
                'amount' => $amount,
                'received_by' => $userId,
                'paid_at' => $data['status'] === 'completed' ? now() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    private function masterDataId(string $category, string $key): ?int
    {
        $id = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', $category)
            ->where('items.key', $key)
            ->value('items.id');

        return $id === null ? null : (int) $id;
    }
}
