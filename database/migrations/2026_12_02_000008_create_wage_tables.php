<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_wages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('worker_id')
                ->constrained('factory_workers')
                ->restrictOnDelete();
            $table->date('wage_period_start');
            $table->date('wage_period_end');
            $table->foreignId('wage_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('calculated_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('calculated_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['business_id', 'worker_id', 'wage_period_start', 'wage_period_end'],
                'employee_wages_business_worker_period_unique'
            );
        });

        Schema::create('employee_wage_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_wage_id')
                ->constrained('employee_wages')
                ->cascadeOnDelete();
            $table->foreignId('worker_production_record_id')
                ->unique()
                ->constrained('worker_production_records')
                ->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('employee_wage_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_wage_id')
                ->constrained('employee_wages')
                ->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->foreignId('payment_method_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('payment_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('paid_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('reference_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(
                ['employee_wage_id', 'payment_status_id'],
                'employee_wage_payments_wage_status_index'
            );
            $table->index('reference_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_wage_payments');
        Schema::dropIfExists('employee_wage_items');
        Schema::dropIfExists('employee_wages');
    }
};
