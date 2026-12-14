<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assigned_plan_material_usages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('production_plan_id')->constrained('assigned_production_plans')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('material_index');
            $table->string('material_name', 180);
            $table->decimal('quantity_used', 15, 3);
            $table->string('unit', 30);
            $table->date('used_on');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['production_plan_id', 'material_index', 'used_on'], 'plan_material_usage_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assigned_plan_material_usages');
    }
};
