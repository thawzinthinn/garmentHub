<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('rfq_damage_replacement_deliveries')) {
            Schema::create('rfq_damage_replacement_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('goods_receipt_id')->constrained('rfq_goods_receipts', 'id', 'damage_replacement_receipt_fk')->cascadeOnDelete();
            $table->foreignId('business_owner_id')->constrained('users', 'id', 'damage_replacement_owner_fk')->restrictOnDelete();
            $table->foreignId('supplier_profile_id')->constrained('supplier_profiles', 'id', 'damage_replacement_supplier_fk')->restrictOnDelete();
            $table->string('reference', 40)->unique();
            $table->string('status', 24)->default('sent');
            $table->text('supplier_note')->nullable();
            $table->dateTime('shipped_at');
            $table->foreignId('received_by')->nullable()->constrained('users', 'id', 'damage_replacement_receiver_fk')->nullOnDelete();
            $table->dateTime('received_at')->nullable();
            $table->timestamps();

            $table->index(['business_owner_id', 'status'], 'damage_replacement_owner_status_index');
            $table->index(['supplier_profile_id', 'status'], 'damage_replacement_supplier_status_index');
            });
        }

        if (! Schema::hasTable('rfq_damage_replacement_delivery_items')) {
            Schema::create('rfq_damage_replacement_delivery_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('delivery_id')->constrained('rfq_damage_replacement_deliveries', 'id', 'damage_replacement_delivery_fk')->cascadeOnDelete();
            $table->foreignId('goods_receipt_item_id')->constrained('rfq_goods_receipt_items', 'id', 'damage_replacement_item_fk')->restrictOnDelete();
            $table->decimal('sent_quantity', 15, 3);
            $table->decimal('received_quantity', 15, 3)->default(0);
            $table->decimal('accepted_quantity', 15, 3)->default(0);
            $table->decimal('rejected_quantity', 15, 3)->default(0);
            $table->decimal('previous_stock', 15, 3)->nullable();
            $table->decimal('new_stock', 15, 3)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->unique(['delivery_id', 'goods_receipt_item_id'], 'damage_replacement_delivery_item_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_damage_replacement_delivery_items');
        Schema::dropIfExists('rfq_damage_replacement_deliveries');
    }
};
