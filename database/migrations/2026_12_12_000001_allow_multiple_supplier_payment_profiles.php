<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('supplier_payment_profiles', function (Blueprint $table): void {
            $table->index('supplier_profile_id', 'supplier_payment_profiles_supplier_profile_id_index');
        });

        Schema::table('supplier_payment_profiles', function (Blueprint $table): void {
            $table->dropUnique('supplier_payment_profiles_supplier_profile_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('supplier_payment_profiles', function (Blueprint $table): void {
            $table->unique('supplier_profile_id');
        });

        Schema::table('supplier_payment_profiles', function (Blueprint $table): void {
            $table->dropIndex('supplier_payment_profiles_supplier_profile_id_index');
        });
    }
};
