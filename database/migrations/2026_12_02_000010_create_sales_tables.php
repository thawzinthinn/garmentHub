<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('customer_name', 180);
            $table->foreignId('customer_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->string('phone', 30)->nullable();
            $table->string('email', 190)->nullable();
            $table->foreignId('customer_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'customer_name'], 'customers_business_name_index');
            $table->index(['business_id', 'phone'], 'customers_business_phone_index');
            $table->index(['business_id', 'email'], 'customers_business_email_index');
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();
            $table->string('sale_number', 50);
            $table->foreignId('sale_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('sale_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('sale_date');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'sale_number'], 'sales_business_number_unique');
            $table->index(['business_id', 'sale_date'], 'sales_business_date_index');
            $table->index(
                ['business_id', 'sale_status_id', 'sale_date'],
                'sales_business_status_date_index'
            );
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')
                ->constrained('sales')
                ->cascadeOnDelete();
            $table->foreignId('variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->timestamps();

            $table->index(['sale_id', 'variant_id'], 'sale_items_sale_variant_index');
        });

        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')
                ->constrained('sales')
                ->cascadeOnDelete();
            $table->foreignId('payment_method_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('payment_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('reference_number', 100)->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(
                ['sale_id', 'payment_status_id'],
                'sale_payments_sale_status_index'
            );
            $table->index('reference_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('customers');
    }
};
