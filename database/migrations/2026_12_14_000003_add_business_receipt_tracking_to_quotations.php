<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->dateTime('business_received_at')->nullable()->after('supplier_transfer_note');
            $table->foreignId('business_received_by')->nullable()->after('business_received_at')
                ->constrained('users')->nullOnDelete();
            $table->text('business_receipt_note')->nullable()->after('business_received_by');
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('business_received_by');
            $table->dropColumn(['business_received_at', 'business_receipt_note']);
        });
    }
};
