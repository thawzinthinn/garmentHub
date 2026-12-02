<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add the missing fields to the existing businesses table.
     */
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            // Unique code for identifying each business.
            $table->string('business_code', 50)
                ->unique()
                ->after('business_name');

            // Increase business name length from 150 to 180.
            $table->string('business_name', 180)
                ->change();

            // Make business status required.
            $table->unsignedBigInteger('business_status_id')
                ->nullable(false)
                ->change();
        });
    }

    /**
     * Reverse the changes.
     */
    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            // Remove the unique business code.
            $table->dropUnique(['business_code']);
            $table->dropColumn('business_code');

            // Restore the original business name length.
            $table->string('business_name', 150)
                ->change();

            // Restore nullable business status.
            $table->unsignedBigInteger('business_status_id')
                ->nullable()
                ->change();
        });
    }
};
