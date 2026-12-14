<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_access_requests', function (Blueprint $table): void {
            $table->foreignId('business_owner_id')
                ->nullable()
                ->after('business_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('business_id')->nullable()->change();
        });

        DB::table('business_access_requests as requests')
            ->join('businesses', 'businesses.id', '=', 'requests.business_id')
            ->update(['requests.business_owner_id' => DB::raw('businesses.owner_user_id')]);
    }

    public function down(): void
    {
        if (DB::table('business_access_requests')->whereNull('business_id')->exists()) {
            throw new \RuntimeException(
                'Cannot roll back: employee access requests exist for owners without a business record.'
            );
        }

        Schema::table('business_access_requests', function (Blueprint $table): void {
            $table->dropForeign(['business_owner_id']);
            $table->dropColumn('business_owner_id');
            $table->foreignId('business_id')->nullable(false)->change();
        });
    }
};
