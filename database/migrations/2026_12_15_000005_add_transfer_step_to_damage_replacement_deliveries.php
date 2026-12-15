<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfq_damage_replacement_deliveries', function (Blueprint $table): void {
            $table->dateTime('transferred_at')->nullable()->after('shipped_at');
            $table->foreignId('transferred_by')->nullable()->after('transferred_at')
                ->constrained('users', 'id', 'damage_replacement_transferred_by_fk')->nullOnDelete();
        });

        // Replacement deliveries created before the transfer step were already visible to employees.
        DB::table('rfq_damage_replacement_deliveries')->where('status', 'sent')->update([
            'status' => 'transferred',
            'transferred_at' => DB::raw('shipped_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('rfq_damage_replacement_deliveries', function (Blueprint $table): void {
            $table->dropForeign('damage_replacement_transferred_by_fk');
            $table->dropColumn(['transferred_at', 'transferred_by']);
        });
    }
};
