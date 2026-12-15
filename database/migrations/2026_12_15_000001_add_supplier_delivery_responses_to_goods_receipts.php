<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->string('supplier_delivery_response', 40)->nullable()->after('notes');
            $table->text('supplier_delivery_response_note')->nullable()->after('supplier_delivery_response');
            $table->dateTime('supplier_delivery_response_at')->nullable()->after('supplier_delivery_response_note');
            $table->foreignId('supplier_delivery_response_by')->nullable()->after('supplier_delivery_response_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->dropForeign(['supplier_delivery_response_by']);
            $table->dropColumn([
                'supplier_delivery_response',
                'supplier_delivery_response_note',
                'supplier_delivery_response_at',
                'supplier_delivery_response_by',
            ]);
        });
    }
};
