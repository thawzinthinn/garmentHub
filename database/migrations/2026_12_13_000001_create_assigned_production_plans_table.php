<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assigned_production_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->string('plan_number', 40)->unique();
            $table->string('product_name', 180);
            $table->unsignedInteger('quantity');
            $table->string('priority', 20)->default('normal');
            $table->date('start_date');
            $table->date('expected_completion_date');
            $table->json('materials')->nullable();
            $table->text('instructions')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->timestamps();

            $table->index(['business_owner_id', 'created_at']);
            $table->index(['employee_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assigned_production_plans');
    }
};
