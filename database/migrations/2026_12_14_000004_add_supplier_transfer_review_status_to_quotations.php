<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->string('business_receipt_status', 20)->nullable()->after('business_receipt_note');
        });

        DB::table('quotations')->whereNotNull('business_received_at')->update([
            'business_receipt_status' => 'accepted',
        ]);
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropColumn('business_receipt_status');
        });
    }
};
