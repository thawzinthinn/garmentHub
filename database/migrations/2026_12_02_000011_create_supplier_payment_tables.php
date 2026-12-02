<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_payment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')
                ->restrictOnDelete();
            $table->decimal('requested_amount', 15, 2);
            $table->foreignId('request_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('request_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->date('due_date')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index(
                ['business_id', 'request_status_id'],
                'supplier_payment_requests_business_status_index'
            );
            $table->index(
                ['purchase_order_id', 'request_status_id'],
                'supplier_payment_requests_order_status_index'
            );
        });

        Schema::create('supplier_payment_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_payment_request_id')
                ->constrained('supplier_payment_requests')
                ->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->foreignId('payment_method_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->string('payment_reference', 100)->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('confirmation_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(
                ['supplier_payment_request_id', 'confirmation_status_id'],
                'supplier_payment_records_request_status_index'
            );
            $table->index('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payment_records');
        Schema::dropIfExists('supplier_payment_requests');
    }
};
