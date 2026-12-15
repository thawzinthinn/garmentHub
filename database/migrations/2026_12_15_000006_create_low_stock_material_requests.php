<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('low_stock_material_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('business_owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('stock_at_request', 15, 3);
            $table->decimal('requested_quantity', 15, 3);
            $table->date('needed_by');
            $table->text('note')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['business_owner_id', 'status'], 'low_stock_request_owner_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('low_stock_material_requests');
    }
};
