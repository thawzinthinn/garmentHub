<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('production_order_item_id')
                ->constrained('production_order_items')
                ->restrictOnDelete();
            $table->decimal('inspected_quantity', 15, 3);
            $table->decimal('accepted_quantity', 15, 3)->default(0);
            $table->decimal('rework_quantity', 15, 3)->default(0);
            $table->decimal('rejected_quantity', 15, 3)->default(0);
            $table->foreignId('inspection_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('inspected_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('inspected_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(
                ['production_order_item_id', 'inspected_at'],
                'quality_inspections_item_inspected_index'
            );
        });

        Schema::create('finished_goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('production_order_id')
                ->constrained('production_orders')
                ->restrictOnDelete();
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

            $table->unique(
                ['business_id', 'receipt_number'],
                'finished_goods_receipts_business_number_unique'
            );
            $table->index(
                ['production_order_id', 'received_at'],
                'finished_goods_receipts_order_received_index'
            );
        });

        Schema::create('finished_goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finished_goods_receipt_id')
                ->constrained('finished_goods_receipts')
                ->cascadeOnDelete();
            $table->foreignId('quality_inspection_id')
                ->constrained('quality_inspections')
                ->restrictOnDelete();
            $table->decimal('accepted_quantity', 15, 3);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(
                ['finished_goods_receipt_id', 'quality_inspection_id'],
                'fg_receipt_items_receipt_inspection_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finished_goods_receipt_items');
        Schema::dropIfExists('finished_goods_receipts');
        Schema::dropIfExists('quality_inspections');
    }
};
