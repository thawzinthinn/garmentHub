<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('raw_materials', function (Blueprint $table): void {
            $table->foreignId('business_owner_id')->nullable()->after('business_id')
                ->constrained('users')->restrictOnDelete();
            $table->decimal('recent_stock', 15, 3)->default(0)->after('reorder_level');
            $table->decimal('total_stock', 15, 3)->default(0)->after('recent_stock');
            $table->unique(['business_owner_id', 'material_catalog_id'], 'raw_materials_owner_catalog_unique');
            $table->foreignId('business_id')->nullable()->change();
        });

        DB::table('raw_materials as materials')
            ->join('businesses', 'businesses.id', '=', 'materials.business_id')
            ->update(['materials.business_owner_id' => DB::raw('businesses.owner_user_id')]);

        Schema::table('rfq_goods_receipt_items', function (Blueprint $table): void {
            $table->decimal('previous_stock', 15, 3)->nullable()->after('accepted_quantity');
            $table->decimal('new_stock', 15, 3)->nullable()->after('previous_stock');
        });
    }

    public function down(): void
    {
        if (DB::table('raw_materials')->whereNull('business_id')->exists()) {
            throw new RuntimeException('Cannot remove owner-level material stock while owner-only raw material records exist.');
        }

        Schema::table('rfq_goods_receipt_items', function (Blueprint $table): void {
            $table->dropColumn(['previous_stock', 'new_stock']);
        });

        Schema::table('raw_materials', function (Blueprint $table): void {
            $table->dropUnique('raw_materials_owner_catalog_unique');
            $table->dropConstrainedForeignId('business_owner_id');
            $table->dropColumn(['recent_stock', 'total_stock']);
            $table->foreignId('business_id')->nullable(false)->change();
        });
    }
};
