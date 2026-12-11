<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfqs', function (Blueprint $table): void {
            $table->foreignId('business_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('rfqs')->whereNull('business_id')->exists()) {
            throw new \RuntimeException(
                'Cannot make rfqs.business_id required while RFQs without a business are present.'
            );
        }

        Schema::table('rfqs', function (Blueprint $table): void {
            $table->foreignId('business_id')->nullable(false)->change();
        });
    }
};
