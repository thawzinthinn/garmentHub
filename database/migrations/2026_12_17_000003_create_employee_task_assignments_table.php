<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_task_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->string('task_type', 40);
            $table->unsignedBigInteger('task_id');
            $table->timestamps();

            $table->unique(['task_type', 'task_id'], 'employee_task_assignments_task_unique');
            $table->index(['business_owner_id', 'task_type'], 'employee_task_assignments_owner_type_index');
            $table->index(['employee_id', 'task_type'], 'employee_task_assignments_employee_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_task_assignments');
    }
};
