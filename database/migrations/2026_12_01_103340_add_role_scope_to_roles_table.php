<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {

            // Distinguishes platform roles from business roles.
            // Existing roles are classified as platform roles.
            $table->string('role_scope', 20)
                ->default('platform')
                ->after('guard_name')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropIndex(['role_scope']);
            $table->dropColumn('role_scope');
        });
    }
};
