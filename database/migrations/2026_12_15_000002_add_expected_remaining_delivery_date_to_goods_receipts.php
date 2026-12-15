<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->date('supplier_remaining_expected_date')->nullable()->after('supplier_delivery_response_note');
        });
    }

    public function down(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->dropColumn('supplier_remaining_expected_date');
        });
    }
};
