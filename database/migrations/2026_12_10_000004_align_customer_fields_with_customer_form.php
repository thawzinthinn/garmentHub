<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->dropForeign(['customer_type_id']);
            $table->dropColumn('customer_type_id');
            $table->string('customer_code', 50)->nullable()->after('customer_name');
            $table->string('company_name', 180)->nullable()->after('customer_code');
            $table->unique(
                ['business_id', 'customer_code'],
                'customers_business_code_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->dropUnique('customers_business_code_unique');
            $table->dropColumn(['customer_code', 'company_name']);
            $table->foreignId('customer_type_id')
                ->nullable()
                ->after('customer_name')
                ->constrained('master_data_items')
                ->restrictOnDelete();
        });
    }
};
