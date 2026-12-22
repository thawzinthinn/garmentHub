<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table): void {
            $table->foreignId('variant_id')->nullable()->change();
            $table->string('product_name_snapshot', 180)->nullable()->after('variant_id');
            $table->string('variant_label_snapshot', 180)->nullable()->after('product_name_snapshot');
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('sale_items')->whereNull('variant_id')->exists()) {
            throw new RuntimeException('Cannot roll back sales with free-text finished goods items.');
        }

        Schema::table('sale_items', function (Blueprint $table): void {
            $table->dropColumn(['product_name_snapshot', 'variant_label_snapshot']);
            $table->foreignId('variant_id')->nullable(false)->change();
        });
    }
};
