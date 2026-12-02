<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            // Business roles reuse the existing roles table (role_scope = business).
            $table->foreignId('business_role_id')
                ->constrained('roles')
                ->restrictOnDelete();
            $table->foreignId('membership_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('joined_at')->nullable();
            $table->dateTime('left_at')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'user_id'], 'business_memberships_business_user_unique');
            $table->index(
                ['user_id', 'membership_status_id'],
                'business_memberships_user_status_index'
            );
        });

        Schema::create('business_access_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('membership_id')
                ->nullable()
                ->constrained('business_memberships')
                ->nullOnDelete();
            $table->foreignId('request_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('requested_business_role_id')
                ->constrained('roles')
                ->restrictOnDelete();
            $table->text('request_reason')->nullable();
            $table->foreignId('request_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamps();

            $table->index(
                ['business_id', 'user_id', 'request_status_id'],
                'business_access_business_user_status_index'
            );
            $table->index(
                ['user_id', 'request_status_id'],
                'business_access_user_status_index'
            );
            $table->index('membership_id', 'business_access_membership_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_access_requests');
        Schema::dropIfExists('business_memberships');
    }
};
