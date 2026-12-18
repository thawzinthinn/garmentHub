<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->string('finished_goods_transfer_status', 20)->nullable()->after('finished_goods_transferred_at');
        });

        DB::table('assigned_production_plans')
            ->whereNotNull('finished_goods_transferred_at')
            ->update(['finished_goods_transfer_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->dropColumn('finished_goods_transfer_status');
        });
    }
};
