<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('notification_type_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->string('title', 180);
            $table->text('message');
            $table->string('related_type', 100)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(
                ['user_id', 'read_at', 'created_at'],
                'notifications_user_read_created_index'
            );
            $table->index(['related_type', 'related_id'], 'notifications_related_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
