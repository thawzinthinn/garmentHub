<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supplier_material_listings', function (Blueprint $table): void {
            $table->decimal('available_quantity', 15, 3)->nullable()->after('minimum_order_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('supplier_material_listings', function (Blueprint $table): void {
            $table->dropColumn('available_quantity');
        });
    }
};
