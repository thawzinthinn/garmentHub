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
            $table->decimal('total_amount', 15, 2)->nullable();
        });

        Schema::table('quotation_items', function (Blueprint $table): void {
            $table->decimal('total_amount', 15, 2)->nullable();
        });

        DB::table('quotation_items')->update([
            'total_amount' => DB::raw('ROUND(unit_price * offered_quantity, 2)'),
        ]);

        DB::table('quotations')->update([
            'total_amount' => DB::raw(
                '(SELECT COALESCE(SUM(quotation_items.total_amount), 0) '
                . 'FROM quotation_items '
                . 'WHERE quotation_items.quotation_id = quotations.id)'
            ),
        ]);
    }

    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table): void {
            $table->dropColumn('total_amount');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropColumn('total_amount');
        });
    }
};
