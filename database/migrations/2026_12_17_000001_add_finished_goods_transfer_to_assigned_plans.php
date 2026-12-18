<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->timestamp('finished_goods_transferred_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->dropColumn('finished_goods_transferred_at');
        });
    }
};
