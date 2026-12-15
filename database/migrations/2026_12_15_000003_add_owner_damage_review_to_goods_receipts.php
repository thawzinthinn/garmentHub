<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->dateTime('damage_reviewed_at')->nullable()->after('supplier_remaining_expected_date');
            $table->foreignId('damage_reviewed_by')->nullable()->after('damage_reviewed_at')->constrained('users')->nullOnDelete();
            $table->text('damage_review_note')->nullable()->after('damage_reviewed_by');
        });
    }

    public function down(): void
    {
        Schema::table('rfq_goods_receipts', function (Blueprint $table): void {
            $table->dropForeign(['damage_reviewed_by']);
            $table->dropColumn(['damage_reviewed_at', 'damage_reviewed_by', 'damage_review_note']);
        });
    }
};
