<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // User's phone number
            $table->string('phone', 30)
                ->nullable()
                ->unique()
                ->after('email');

            // Registration account type:
            // business_owner, supplier, employee
            $table->string('account_type', 30)
                ->nullable()
                ->after('phone');

            // Account status references master_data_items
            $table->foreignId('account_status_id')
                ->nullable()
                ->after('account_type')
                ->constrained('master_data_items')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropForeign(['account_status_id']);

            $table->dropUnique(['phone']);

            $table->dropColumn([
                'phone',
                'account_type',
                'account_status_id',
            ]);
        });
    }
};
