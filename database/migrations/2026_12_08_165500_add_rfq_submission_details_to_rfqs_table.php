<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfqs', function (Blueprint $table): void {
            $table->date('quotation_deadline')->nullable();
            $table->string('delivery_address', 500)->nullable();
            $table->string('payment_preference', 80)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rfqs', function (Blueprint $table): void {
            $table->dropColumn([
                'quotation_deadline',
                'delivery_address',
                'payment_preference',
            ]);
        });
    }
};
