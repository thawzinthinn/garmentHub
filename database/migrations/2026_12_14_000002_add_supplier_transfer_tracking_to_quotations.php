<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->string('supplier_transfer_status', 30)->default('awaiting_payment');
            $table->timestamp('supplier_transferred_at')->nullable();
            $table->unsignedBigInteger('supplier_transferred_by')->nullable();
            $table->text('supplier_transfer_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropColumn([
                'supplier_transfer_status',
                'supplier_transferred_at',
                'supplier_transferred_by',
                'supplier_transfer_note',
            ]);
        });
    }
};
