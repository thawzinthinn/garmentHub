<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_code', 50)->unique();
            $table->string('category_name', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('measurement_units', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code', 30)->unique();
            $table->string('unit_name', 80);
            $table->string('unit_symbol', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('material_catalog', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_category_id')
                ->constrained('material_categories')
                ->restrictOnDelete();
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->string('material_name', 180);
            $table->string('material_code', 50)->unique();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('material_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_catalog');
        Schema::dropIfExists('measurement_units');
        Schema::dropIfExists('material_categories');
    }
};
