<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();

            // The user who owns this business.
            $table->foreignId('owner_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('business_name', 150);
            $table->text('description')->nullable();

            $table->string('business_email')->nullable();
            $table->string('business_phone', 30)->nullable();

            // Business status will reference a master data item.
            $table->foreignId('business_status_id')
                ->nullable()
                ->constrained('master_data_items')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('owner_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
