<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->unique()
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('warehouse_name', 150);
            $table->string('warehouse_code', 50);
            $table->decimal('total_capacity_m3', 15, 3);
            $table->decimal('capacity_warning_percent', 5, 2)->default(80);
            $table->foreignId('warehouse_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('product_code', 50);
            $table->string('product_name', 180);
            $table->text('description')->nullable();
            $table->foreignId('product_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['business_id', 'product_code'], 'products_business_code_unique');
            $table->index(['business_id', 'product_name'], 'products_business_name_index');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->string('sku', 80);
            $table->string('size', 50)->nullable();
            $table->string('color', 50)->nullable();
            $table->decimal('selling_price', 15, 2);
            $table->foreignId('variant_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->decimal('storage_volume_per_unit_m3', 15, 6)->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'sku'], 'product_variants_product_sku_unique');
        });

        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('material_catalog_id')
                ->constrained('material_catalog')
                ->restrictOnDelete();
            $table->string('material_code', 50);
            $table->string('material_name', 180);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->decimal('reorder_level', 15, 3)->default(0);
            $table->foreignId('material_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->decimal('storage_volume_per_unit_m3', 15, 6)->default(0);
            $table->timestamps();

            $table->unique(['business_id', 'material_code'], 'raw_materials_business_code_unique');
            $table->unique(['business_id', 'material_catalog_id'], 'raw_materials_business_catalog_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('warehouses');
    }
};
