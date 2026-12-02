<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('supplier_name', 180);
            $table->string('supplier_code', 50)->unique();
            $table->text('description')->nullable();
            $table->foreignId('supplier_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('supplier_material_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->cascadeOnDelete();
            $table->foreignId('material_catalog_id')
                ->constrained('material_catalog')
                ->restrictOnDelete();
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('minimum_order_quantity', 15, 3)->nullable();
            $table->foreignId('availability_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('listing_review_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(
                ['supplier_profile_id', 'material_catalog_id'],
                'supplier_listings_supplier_catalog_unique'
            );
            $table->index(
                ['listing_review_status_id', 'created_at'],
                'supplier_listings_review_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_material_listings');
        Schema::dropIfExists('supplier_profiles');
    }
};
