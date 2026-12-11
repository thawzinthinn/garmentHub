<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table): void {
            $table->unsignedSmallInteger('delivery_days')->nullable();
            $table->string('payment_terms', 50)->nullable();
            $table->unsignedTinyInteger('advance_percentage')->nullable();
            $table->text('payment_note')->nullable();
            $table->json('payment_methods')->nullable();
            $table->json('payment_details')->nullable();
        });

        Schema::table('rfq_recipients', function (Blueprint $table): void {
            $table->text('response_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rfq_recipients', function (Blueprint $table): void {
            $table->dropColumn('response_notes');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropColumn([
                'delivery_days',
                'payment_terms',
                'advance_percentage',
                'payment_note',
                'payment_methods',
                'payment_details',
            ]);
        });
    }
};
