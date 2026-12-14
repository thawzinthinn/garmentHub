<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_plan_daily_outputs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('production_plan_id')->constrained('assigned_production_plans')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->date('work_date');
            $table->unsignedInteger('quantity_completed');
            $table->timestamps();

            $table->index(['production_plan_id', 'work_date']);
            $table->index(['employee_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_plan_daily_outputs');
    }
};
