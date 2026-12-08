<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supplier_material_listing_colors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_material_listing_id')
                ->constrained('supplier_material_listings', 'id', 'sm_listing_fk')
                ->cascadeOnDelete();

            $table->foreignId('color_id')
                ->constrained('colors', 'id', 'sm_color_fk')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique([
                'supplier_material_listing_id',
                'color_id'
            ], 'listing_color_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_material_listing_colors');
    }
};