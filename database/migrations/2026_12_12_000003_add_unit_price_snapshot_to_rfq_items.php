<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfq_items', function (Blueprint $table): void {
            $table->decimal('unit_price', 15, 2)->nullable();
        });

        DB::table('rfq_items as items')
            ->join('rfq_recipients as recipients', 'recipients.rfq_id', '=', 'items.rfq_id')
            ->join('supplier_material_listings as listings', function ($join): void {
                $join->on('listings.supplier_profile_id', '=', 'recipients.supplier_profile_id')
                    ->on('listings.material_catalog_id', '=', 'items.material_catalog_id');
            })
            ->whereNull('items.unit_price')
            ->whereNotNull('listings.unit_price')
            ->select(['items.id', 'listings.unit_price'])
            ->orderBy('items.id')
            ->get()
            ->each(function (object $row): void {
                DB::table('rfq_items')
                    ->where('id', $row->id)
                    ->update(['unit_price' => $row->unit_price]);
            });

        DB::table('rfq_items')
            ->select('rfq_id')
            ->selectRaw('COUNT(*) as item_count, COUNT(unit_price) as priced_item_count, SUM(requested_quantity * unit_price) as total_amount')
            ->groupBy('rfq_id')
            ->get()
            ->each(function (object $row): void {
                if ((int) $row->item_count !== (int) $row->priced_item_count) {
                    return;
                }

                DB::table('rfqs')
                    ->where('id', $row->rfq_id)
                    ->whereNull('total_amount')
                    ->update(['total_amount' => round((float) $row->total_amount, 2)]);
            });
    }

    public function down(): void
    {
        Schema::table('rfq_items', function (Blueprint $table): void {
            $table->dropColumn('unit_price');
        });
    }
};
