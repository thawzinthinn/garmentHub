<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfq_goods_receipts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quotation_id')->unique()->constrained('quotations')->cascadeOnDelete();
            $table->foreignId('business_owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->string('decision', 30);
            $table->dateTime('received_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['business_owner_id', 'received_at'], 'rfq_goods_receipt_owner_date_index');
        });

        Schema::create('rfq_goods_receipt_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('goods_receipt_id')->constrained('rfq_goods_receipts')->cascadeOnDelete();
            $table->foreignId('quotation_item_id')->constrained('quotation_items')->restrictOnDelete();
            $table->decimal('order_quantity', 15, 3);
            $table->decimal('received_quantity', 15, 3)->default(0);
            $table->decimal('rejected_quantity', 15, 3)->default(0);
            $table->decimal('accepted_quantity', 15, 3)->default(0);
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->unique(['goods_receipt_id', 'quotation_item_id'], 'rfq_goods_receipt_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_goods_receipt_items');
        Schema::dropIfExists('rfq_goods_receipts');
    }
};
