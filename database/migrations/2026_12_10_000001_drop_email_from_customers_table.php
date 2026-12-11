<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('customers', 'email')) {
            return;
        }

        Schema::table('customers', function (Blueprint $table): void {
            $table->dropIndex('customers_business_email_index');
            $table->dropColumn('email');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('customers', 'email')) {
            return;
        }

        Schema::table('customers', function (Blueprint $table): void {
            $table->string('email', 190)->nullable()->after('phone');
            $table->index(['business_id', 'email'], 'customers_business_email_index');
        });
    }
};
