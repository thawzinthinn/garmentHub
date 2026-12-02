<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Correct the existing businesses table structure.
     */
    public function up(): void
    {
        // This migration duplicates the earlier "add missing fields" migration.
        // Guard it so it stays safe when that migration already ran.
        if (Schema::hasColumn('businesses', 'business_code')) {
            return;
        }

        Schema::table('businesses', function (Blueprint $table) {

            // Add a unique business identification code.
            $table->string('business_code', 50)
                ->unique()
                ->after('business_name');

            // Increase business name length to 180 characters.
            $table->string('business_name', 180)->change();

            // Make business status required.
            $table->unsignedBigInteger('business_status_id')
                ->nullable(false)
                ->change();
        });
    }

    /**
     * Reverse the schema changes.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('businesses', 'business_code')) {
            return;
        }

        Schema::table('businesses', function (Blueprint $table) {

            $table->dropUnique(['business_code']);
            $table->dropColumn('business_code');

            $table->string('business_name', 150)->change();

            $table->unsignedBigInteger('business_status_id')
                ->nullable()
                ->change();
        });
    }
};
