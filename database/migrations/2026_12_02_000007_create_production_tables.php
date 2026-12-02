<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('order_number', 50);
            $table->foreignId('production_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->date('planned_start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->dateTime('actual_start_date')->nullable();
            $table->dateTime('actual_end_date')->nullable();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'order_number'], 'production_orders_business_number_unique');
            $table->index(
                ['business_id', 'production_status_id'],
                'production_orders_business_status_index'
            );
        });

        Schema::create('production_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')
                ->constrained('production_orders')
                ->cascadeOnDelete();
            $table->foreignId('variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();
            $table->decimal('target_quantity', 15, 3);
            $table->decimal('completed_quantity', 15, 3)->default(0);
            $table->foreignId('item_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(
                ['production_order_id', 'variant_id'],
                'production_order_items_order_variant_unique'
            );
        });

        Schema::create('production_order_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_item_id')
                ->constrained('production_order_items')
                ->cascadeOnDelete();
            $table->foreignId('raw_material_id')
                ->constrained('raw_materials')
                ->restrictOnDelete();
            $table->string('material_name_snapshot', 180);
            $table->decimal('required_quantity', 15, 3);
            $table->decimal('reserved_quantity', 15, 3)->default(0);
            $table->decimal('issued_quantity', 15, 3)->default(0);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->decimal('unit_cost_snapshot', 15, 2)->nullable();
            $table->timestamps();

            $table->unique(
                ['production_order_item_id', 'raw_material_id'],
                'production_order_materials_item_material_unique'
            );
        });

        Schema::create('factory_workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('worker_code', 50);
            $table->string('full_name', 150);
            $table->string('phone', 30)->nullable();
            $table->foreignId('worker_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->date('hired_at')->nullable();
            $table->date('deactivated_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'worker_code'], 'factory_workers_business_code_unique');
            $table->index(['business_id', 'full_name'], 'factory_workers_business_name_index');
        });

        Schema::create('material_issuances', function (Blueprint $table) {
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
            $table->string('issuance_number', 50);
            $table->foreignId('issuance_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('issued_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('issued_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'issuance_number'], 'material_issuances_business_number_unique');
            $table->index(
                ['production_order_id', 'issuance_status_id'],
                'material_issuances_order_status_index'
            );
        });

        Schema::create('material_issuance_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_issuance_id')
                ->constrained('material_issuances')
                ->cascadeOnDelete();
            $table->foreignId('production_order_material_id')
                ->constrained('production_order_materials')
                ->restrictOnDelete();
            $table->decimal('issued_quantity', 15, 3);
            $table->timestamps();

            $table->unique(
                ['material_issuance_id', 'production_order_material_id'],
                'material_issuance_items_issuance_material_unique'
            );
        });

        Schema::create('worker_production_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('worker_id')
                ->constrained('factory_workers')
                ->restrictOnDelete();
            $table->foreignId('production_order_item_id')
                ->constrained('production_order_items')
                ->restrictOnDelete();
            $table->string('task_description', 180)->nullable();
            $table->decimal('completed_quantity', 15, 3);
            $table->decimal('piece_rate', 15, 2);
            $table->decimal('total_wage', 15, 2);
            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('recorded_at');
            $table->timestamps();

            $table->index(
                ['business_id', 'worker_id', 'recorded_at'],
                'worker_production_business_worker_date_index'
            );
            $table->index(
                ['production_order_item_id', 'recorded_at'],
                'worker_production_item_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_production_records');
        Schema::dropIfExists('material_issuance_items');
        Schema::dropIfExists('material_issuances');
        Schema::dropIfExists('factory_workers');
        Schema::dropIfExists('production_order_materials');
        Schema::dropIfExists('production_order_items');
        Schema::dropIfExists('production_orders');
    }
};
