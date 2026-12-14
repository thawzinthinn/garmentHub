<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->foreignId('product_id')->nullable()->after('plan_number')->constrained('products')->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->after('product_id')->constrained('product_variants')->nullOnDelete();
            $table->string('product_variant_label', 180)->nullable()->after('variant_id');
        });
    }

    public function down(): void
    {
        Schema::table('assigned_production_plans', function (Blueprint $table): void {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
            $table->dropColumn(['product_id', 'variant_id', 'product_variant_label']);
        });
    }
};
