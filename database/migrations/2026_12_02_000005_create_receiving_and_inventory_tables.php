<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')
                ->restrictOnDelete();
            $table->foreignId('shipment_id')
                ->nullable()
                ->constrained('shipments')
                ->nullOnDelete();
            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();
            $table->string('receipt_number', 50);
            $table->foreignId('receipt_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('received_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('received_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'receipt_number'], 'goods_receipts_business_number_unique');
            $table->index(
                ['purchase_order_id', 'received_at'],
                'goods_receipts_order_received_index'
            );
        });

        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goods_receipt_id')
                ->constrained('goods_receipts')
                ->cascadeOnDelete();
            $table->foreignId('po_item_id')
                ->constrained('purchase_order_items')
                ->restrictOnDelete();
            $table->foreignId('shipment_item_id')
                ->nullable()
                ->constrained('shipment_items')
                ->nullOnDelete();
            $table->decimal('received_quantity', 15, 3);
            $table->decimal('accepted_quantity', 15, 3)->default(0);
            $table->decimal('rejected_quantity', 15, 3)->default(0);
            $table->text('rejection_reason')->nullable();
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index(
                ['goods_receipt_id', 'po_item_id'],
                'goods_receipt_items_receipt_po_item_index'
            );
            $table->index('shipment_item_id', 'goods_receipt_items_shipment_item_index');
        });

        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();
            $table->foreignId('raw_material_id')
                ->nullable()
                ->constrained('raw_materials')
                ->nullOnDelete();
            $table->foreignId('variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();
            $table->foreignId('transaction_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->string('direction', 10);
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->string('source_type', 80);
            $table->unsignedBigInteger('source_id');
            $table->unsignedBigInteger('source_line_id')->nullable();
            $table->dateTime('transaction_date');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(
                ['business_id', 'warehouse_id', 'raw_material_id'],
                'inventory_business_warehouse_material_index'
            );
            $table->index(
                ['business_id', 'warehouse_id', 'variant_id'],
                'inventory_business_warehouse_variant_index'
            );
            $table->index(
                ['source_type', 'source_id', 'source_line_id'],
                'inventory_source_index'
            );
            $table->index(
                ['business_id', 'transaction_date'],
                'inventory_business_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
    }
};
